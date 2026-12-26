<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookRequest as BookRequestModel;

class BookRequestController extends Controller
{
    public function index(){
        $requests = BookRequestModel::with('user')->latest()->get();

        return view('request.index', compact('requests'));
    }

    public function process(Request $request){
        $request->validate([
            'request_title' => 'required|string|max:255',
            'request_author' => 'required|string|max:255',
            'request_notes' => 'nullable|string|max:500',
        ]);

        BookRequestModel::create([
            'user_id' => auth()->id(),
            'title' => $request->request_title,
            'author' => $request->request_author,
            'notes' => $request->request_notes,
            'status' => 'open',
        ]);

        return redirect()->route('request.index')->with('success', __('messages.request_created'));
    }

    public function update(Request $request, $id){
        $bookRequest = BookRequestModel::findOrFail($id);

        if ($bookRequest->user_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'request_title' => 'required|string|max:255',
            'request_author' => 'required|string|max:255',
            'request_notes' => 'nullable|string|max:500',
            'request_status' => 'required|in:open,fulfilled',
        ]);

        $bookRequest->update([
            'title' => $request->request_title,
            'author' => $request->request_author,
            'notes' => $request->request_notes,
            'status' => $request->request_status,
        ]);

        return redirect()->route('request.index')->with('success', __('messages.request_updated'));
    }

    public function delete($id){
        $bookRequest = BookRequestModel::findOrFail($id);

        if ($bookRequest->user_id != auth()->id()) {
            abort(403);
        }

        $bookRequest->delete();

        return redirect()->route('request.index')->with('success', __('messages.request_deleted'));
    }
}
