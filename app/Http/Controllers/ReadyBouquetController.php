<?php

namespace App\Http\Controllers;

use App\Models\ReadyBouquet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ReadyBouquetController extends Controller
{
    public function show(){


$data=ReadyBouquet::all();


   return view('ReadyBouquet', compact('data'));
    }
}
