<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // có prefix : "api";
    
    public function index(){
        return "product";

    }
}
