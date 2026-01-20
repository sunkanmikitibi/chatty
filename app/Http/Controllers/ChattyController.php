<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChattyController extends Controller
{
    //
    public function index(Request $request)
    {

        return view('chatty.index');
    }
}
