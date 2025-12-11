<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    /**
     * Display the help page.
     */
    public function index()
    {
        return view('admin.help.index');
    }
}
