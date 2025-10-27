@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<div class="max-w-7xl mx-auto mt-10">
    <h1 class="text-3xl font-bold mb-6">Bienvenido al Panel de Administración</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
        <a href="{{ route('productos.index') }}" class="p-6 bg-blue-500 text-white rounded shadow hover:bg-blue-600 text-center">
            <h2 class="text-xl font-bold">Productos</h2>
            <p>Gestiona todos los productos</p>
        </a>

        <a href="#" class="p-6 bg-green-500 text-white rounded shadow hover:bg-green-600 text-center">
            <h2 class="text-xl font-bold">Usuarios</h2>
            <p>Gestiona todos los clientes</p>
        </a>

        <a href="#" class="p-6 bg-yellow-500 text-white rounded shadow hover:bg-yellow-600 text-center">
            <h2 class="text-xl font-bold">Pedidos</h2>
            <p>Revisa los pedidos de los clientes</p>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="p-6 bg-red-500 text-white rounded shadow hover:bg-red-600 text-center w-full">
                <h2 class="text-xl font-bold">Cerrar sesión</h2>
                <p>Salir del panel</p>
            </button>
        </form>
    </div>
</div>
@endsection
