<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ManagementsController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(5);
        return view('admin.management.index', compact([
            'users'
        ]));
    }

    public function store(Request $request,user $user){
       $user->role='admin';
       $user->save();
        return redirect()->route('admin.management.index')
            ->with('success', 'Updated this user to admin Successfully!');
    }

    public function destroy(Request $request,User $user){
        $user->role='author';
        $user->save();
        return redirect()->route('admin.management.index')
            ->with('success', 'Updated this user to author Successfully!');
    }
}
