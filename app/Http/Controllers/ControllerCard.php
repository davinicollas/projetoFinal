<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControllerCard extends Controller
{
    public function hello($name , Request $request){
       return response()->json([
           'message' => "Hello, $name! Welcome to our API.",
           'tchau' => "Tchau, $request->foo! Volte sempre."
       ]);
    }   
}    