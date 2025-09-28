<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::take(6)->get();
        return view('web.home',compact('products'));
    }
    public function lang($lang)
    {

        session()->put('lang', $lang);
        app()->setLocale($lang);
        return redirect()->back();
    }
}
