<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AnimeController extends Controller
{
    public function index(){
        $response = Http::get('https://api.tenrai.org/v1/genres/anime')->json();
       
        return view('index', compact('response'));
    }

     public function category($id){
        $response = Http::get('https://api.tenrai.org/v1/anime?genres='.$id)->json();
      //dd($response);
        return view('category', compact('response'));
    }

    public function anime($id){
        $response = Http::get('https://api.tenrai.org/v1/anime?'.$id)->json();
        

        return view('anime', compact('response'));
    }
}