<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        return view('web.home', compact('productsCount'));
    }

    public function about() { return view('web.about'); }
    public function services() { return view('web.services'); }
    public function contact() { return view('web.contact'); }
}
