<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BackendController extends Controller
{
    public function dashboard(){
        return view("backend.dashboard");
    }
    public function manageUser(){
        $users = User::orderBy('name','ASC')->get();
        return view("backend.manager-user",compact('users'));
    }
    public function addUser(Request $request){
        $title = $request->title;
        $name = $request->name;
        $email = $request->email;
        $phone = $request->phone;
        $role = $request->role;
        $add = User::create(
            [
                'title' => $title,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'role' => $role,
                'password' => Hash::make('password')
            ]

        );
        return redirect()->back();
    }

    public function edit($id){
        $users = User::orderBy('name','ASC')->get();
        $edit = User::find($id);
        return view("backend.manager-user",compact('users','edit'));
    }
    public function updateUser(Request $request, $id){
        $edit = User::find($id);
        $edit->title = $request->title;
        $edit->name = $request->name;
        $edit->email = $request->email;
        $edit->phone = $request->phone;
        $edit->role = $request->role;
        $edit->save();
        return redirect()->route('manage-user');
    }
    public function deleteUser($id){
        $user = User::find($id);
        $user->delete();
        return redirect()->back();
    }
}
