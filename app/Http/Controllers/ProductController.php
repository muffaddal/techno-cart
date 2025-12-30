<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        $products = Product::orderBy('name')->get();
        
        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }
}
