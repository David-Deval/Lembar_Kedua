<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User as UserModel;

class UserController extends Controller
{
    public function index(){
        $users = UserModel::latest()->get();

        return view('user.index', compact('users'));
    }

    public function process(Request $request){
        $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|unique:users,email',
            'user_phone' => 'nullable|string|max:20',
            'user_role' => 'required|in:pembeli,penjual,admin',
            'user_password' => 'required|min:6',
        ]);

        UserModel::create([
            'name' => $request->user_name,
            'email' => $request->user_email,
            'phone' => $request->user_phone,
            'role' => $request->user_role,
            'password' => Hash::make($request->user_password),
        ]);

        return redirect()->route('user.index')->with('success', __('messages.user_created'));
    }

    public function update(Request $request, $id){
        $user = UserModel::findOrFail($id);

        $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|unique:users,email,' . $id,
            'user_phone' => 'nullable|string|max:20',
            'user_role' => 'required|in:pembeli,penjual,admin',
        ]);

        $user->update([
            'name' => $request->user_name,
            'email' => $request->user_email,
            'phone' => $request->user_phone,
            'role' => $request->user_role,
        ]);

        return redirect()->route('user.index')->with('success', __('messages.user_updated'));
    }

    public function delete($id){
        if (auth()->id() == $id) {
            return back()->with('error', __('messages.cannot_delete_self'));
        }

        $user = UserModel::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', __('messages.user_deleted'));
    }
}
