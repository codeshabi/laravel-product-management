<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ProductWebController extends Controller
{
    public function index()
    {
        return view('products.index');
    }
}