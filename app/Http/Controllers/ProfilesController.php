<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfilesController extends Controller
{
    public function index(){
        $profiles = Profile::all();
        return view('admin.profile.index');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:profiles,email',
            'bio' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:1024',
        ]);
        Profile::create($validated);
        return redirect()->route('admin.profile.index')
                         ->with('success',"Profile created successfully!!");
    }
}
