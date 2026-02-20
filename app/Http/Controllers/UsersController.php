<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index(){
        $users = User::all();
        return view('user.show', ['aa' => $users]);
    }
    public function delete($id){
        $users = User::findOrFail($id);
        $users->delete();
     return redirect()->route('all.user')->with('massege_users','Deleted successfully');
    }
     public function create(){
        return view('user.create');
    }
    public function store(Request $request){
         User::create([
           'id'=>$request->id,
           'name'=>$request->name,
           'email'=>$request->email,
           'password' => bcrypt($request->password),
           'role'=>$request->role,
        ]);
     return redirect()->route('all.user')->with('massege_users','created successfully');

    }

    public function edit($id){
        $users = User::findOrFail($id);
        return view('user.edit', ['edit' => $users]);
    }
    public function update(Request $request){
       $edit = $request->old_id;
       $users = User::findOrFail($edit);

       $users->update([
           'id' => $request->id,
           'name' => $request->name,
           'email' => $request->email,
           'role' => $request->role,
       ]);
       return redirect()->route('all.user')->with('massege_users','updated successfully');
    }
}
