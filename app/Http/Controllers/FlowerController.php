<?php

namespace App\Http\Controllers;

use App\Models\Flower;
use Illuminate\Http\Request;

class FlowerController extends Controller
{
    public function Show(){
 $data= Flower::all();
     return view('Chooseflower', compact('data'));
    }



 public function SaveFlowers(Request $request)
    {
             
$validated=$request->validate([
    "flowers"=>"required|array|min:1|max:5",
    "flowers.*"=>"exists:flowers,id"
]);


        $selectedFlowers = $validated['flowers'];

        // Store the selected flowers in the session
        session(['selectedFlowers' => $selectedFlowers]);

        // Redirect to the wrap selection page
          
        return redirect()->route('WrapPage');
    }


}
