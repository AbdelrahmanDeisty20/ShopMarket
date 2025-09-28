<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('web.contact');
    }
    public function sendRequest(ContactRequest $request)
    {
        $contact = Contact::create($request->validated());
        return response()->json([
            "message"=>__("تم ارسال الرسالة بنجاح وسوف يتم الرد عليك في اقرب وقت")
        ]);
    }
}
