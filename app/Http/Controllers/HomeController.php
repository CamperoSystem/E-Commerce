<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
    {
        $productos = Producto::all();

        $productos->transform(function ($p) {
            $p->imagen_url = $p->imagen ? asset('storage/' . $p->imagen) : asset('images/no-image.png');
            return $p;
        });

        return view('home', compact('productos'));
    }
}
