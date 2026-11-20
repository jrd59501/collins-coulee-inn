<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class FrontDeskController extends Controller
{
    // The front desk's main page
    public function index()
    {
        return view('admin.front-desk');
    }
}
