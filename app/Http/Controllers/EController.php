<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Welcome to Laravel';
        $users = ['John', 'Jane', 'Mark'];
        return view('e', compact('title', 'users'));
    }
}