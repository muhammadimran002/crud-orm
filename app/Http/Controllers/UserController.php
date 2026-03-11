<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('allusers', compact('users'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('adduser');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
        $req->validate([
        'username' => 'required|string|max:255',
        'useremail' => 'required|email|unique:users,email',
        'userage' => 'required|integer|min:18|max:60',
        'usercity' => 'required|string|max:255',
        ]);

        User::create([
            'name' => $req->username,
            'email' => $req->useremail,
            'age' => $req->userage,
            'city' => $req->usercity
        ]);

        return redirect()->route('user.index')->with('success', 'User added successfully!');
    }

    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('viewuser', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('updateuser', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req, string $id)
    {
        $user = User::findOrFail($id);

        $req->validate([
        'username' => 'required|string|max:255',
        'useremail' => 'required|email|unique:users,email,' .$user->id,
        'userage' => 'required|integer|min:18|max:60',
        'usercity' => 'required|string|max:255',
        ]);

        $user->update([
            'name' => $req->username,
            'email' => $req->useremail,
            'age' => $req->userage,
            'city' => $req->usercity
        ]);

        return redirect()->route('user.index')->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        } else{

            $user->delete();
            return redirect()->route('user.index')->with('success', 'User deleted successfully.');
        }
        
    }
}
