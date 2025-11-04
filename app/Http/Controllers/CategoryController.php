<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){

        $allcategories = ['cat 1', 'cat 2', 'cat 3', 'cat 4'];

        return view('second', ['serial' => $allcategories]);
    }
}
