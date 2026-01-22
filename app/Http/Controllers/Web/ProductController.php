<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mocks\ProductMock;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $products = ProductMock::all();
        return view('products.index', compact('products'));
    }


    public function create()
    {
        return view('products.create');
    }


    public function store(Request $request)
    {

        return redirect()->route('products.index');
    }


    public function show($id)
    {

        return view('products.show', compact('id'));
    }


    public function edit($id)
    {
        return view('products.edit', compact('id'));
    }
}
