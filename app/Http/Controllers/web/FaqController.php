<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Questison;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs= Questison::all();
        return view('web.faq',compact('faqs'));
    }
}
