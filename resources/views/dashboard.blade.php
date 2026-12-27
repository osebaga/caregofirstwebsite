@extends('layouts.erp.master')

@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-4 gap-4">

    <div class="bg-white p-4 rounded shadow">
        <h3 class="text-gray-500">Products</h3>
        <p class="text-2xl font-bold">{{ \App\Models\Product::count() }}</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h3 class="text-gray-500">Low Stock</h3>
        <p class="text-2xl font-bold">
            {{ \App\Models\Product::whereColumn('stock_quantity','<=','reorder_level')->count() }}
        </p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h3 class="text-gray-500">Sales</h3>
        <p class="text-2xl font-bold">0</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h3 class="text-gray-500">Revenue</h3>
        <p class="text-2xl font-bold">TZS 0</p>
    </div>

</div>

@endsection
