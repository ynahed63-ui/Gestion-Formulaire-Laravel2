<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create(){
        return view('products.create');
    }
    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|min:3',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|min:10',
        ]);
        return back()->with('success' , 'Produit validé avec succès');
    }
}
