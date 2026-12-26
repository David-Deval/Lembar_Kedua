<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Book as BookModel;
use App\Models\Order as OrderModel;

class OrderController extends Controller
{
    public function index(){
        if (auth()->user()->role == 'penjual') {
            $orders = OrderModel::with(['book.seller', 'buyer'])
                ->whereHas('book', function ($q) {
                    $q->where('user_id', auth()->id());
                })
                ->latest()
                ->get();
        } else {
            $orders = OrderModel::with(['book.seller'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return view('order.index', compact('orders'));
    }

    public function checkout(BookModel $book)
    {
        $book->loadMissing('seller');

        if ($book->stock < 1) {
            return redirect()->route('book.show', $book->id)->with('error', __('messages.order_out_of_stock'));
        }

        return view('order.checkout', compact('book'));
    }

    public function process(Request $request, BookModel $book)
    {
        $request->validate([
            'order_quantity' => 'required|integer|min:1',
            'order_address' => 'required|string|max:500',
        ]);

        return DB::transaction(function () use ($request, $book) {
            $lockedBook = BookModel::lockForUpdate()->findOrFail($book->id);

            if ($lockedBook->stock < $request->order_quantity) {
                return back()->withInput()->with('error', __('messages.insufficient_stock'));
            }

            OrderModel::create([
                'user_id' => auth()->id(),
                'book_id' => $lockedBook->id,
                'quantity' => $request->order_quantity,
                'total_price' => $lockedBook->price * $request->order_quantity,
                'shipping_address' => $request->order_address,
                'status' => 'pending',
            ]);

            return redirect()->route('order.index')->with('success', __('messages.order_created'));
        });
    }

    public function status(Request $request, OrderModel $order)
    {
        $request->validate([
            'order_status' => 'required|in:confirmed,completed,cancelled',
        ]);

        $newStatus = $request->order_status;
        $user = auth()->user();

        return DB::transaction(function () use ($order, $newStatus, $user) {
            $lockedOrder = OrderModel::lockForUpdate()->findOrFail($order->id);
            $book = BookModel::lockForUpdate()->findOrFail($lockedOrder->book_id);

            if ($user->role == 'pembeli') {
                if ($lockedOrder->user_id != $user->id) {
                    abort(403);
                }
                if ($newStatus != 'cancelled' || $lockedOrder->status != 'pending') {
                    return back()->with('error', __('messages.invalid_order_transition'));
                }
            } elseif ($user->role == 'penjual') {
                if ($book->user_id != $user->id) {
                    abort(403);
                }
                $allowed = ($lockedOrder->status == 'pending' && in_array($newStatus, ['confirmed', 'cancelled']))
                    || ($lockedOrder->status == 'confirmed' && $newStatus == 'completed');

                if (!$allowed) {
                    return back()->with('error', __('messages.invalid_order_transition'));
                }
            } else {
                abort(403);
            }

            if ($newStatus == 'completed' && $lockedOrder->status != 'completed') {
                if ($book->stock < $lockedOrder->quantity) {
                    return back()->with('error', __('messages.insufficient_stock'));
                }

                $book->decrement('stock', $lockedOrder->quantity);
            }

            $lockedOrder->update(['status' => $newStatus]);

            return redirect()->route('order.index')->with('success', __('messages.order_updated'));
        });
    }
}