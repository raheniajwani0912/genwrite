<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
   public function index(){
        $users = User::latest()->paginate(5);
        return view('admin.users.index', compact([
            'users'
        ]));
   }

   public function edit(User $user)
    {
        return view('admin.users.edit', compact(['user']));
    }

    public function update(UserRequest $request, User $user)
    {
        $user->update($request->validated());
        return redirect()->route('admin.users.index')
            ->with('success', 'User Updated Successfully!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User Deleted Successfully!');
    }
}
