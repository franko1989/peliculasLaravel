<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PruebaController extends Controller
{
    public function mostrar(){
        return view('admin.layouts.main');
    }
    public function prueba(){
        return view('hola');
    }
}
