<?php

namespace App\Http\Controllers\Web;
<<<<<<< HEAD
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index()
    {
        return view('home');
    }
=======

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function Home()
    {

        return view('products.index');
    }
   
>>>>>>> bc49528e9d5915282c7da24b1313f9c67990e63f
}
