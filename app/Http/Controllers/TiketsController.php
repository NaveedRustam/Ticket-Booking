<?php

namespace App\Http\Controllers;

use App\Models\Tikets;
use Illuminate\Http\Request;

class TiketsController extends Controller
{
    public function index(){
        $tiket = Tikets::all();
        return view('tiket.all' , ['aa' => $tiket]);
    }
    public function del($id){
        $tikets = Tikets::findOrFail($id);
        $tikets->delete();
         return redirect()->route('all.ticket')->with('massege_members','deleted successfully');
    }
      public function all(){
       $tiket = auth()->user()->tikets;
        return view('tiket.showUser' , ['aa' => $tiket]);
    }
      public function delete($id){
        $tikets = Tikets::findOrFail($id);
        $tikets->delete();
         return redirect()->route('all.tikets')->with('massege_members','deleted successfully');
    }
    
}

