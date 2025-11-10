@extends('adminlte::page')

@section('title', 'Detail Product')

@section('content_header')
<h1>Detail Product</h1>
@stop

@section('plugins.Datatables', true)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $product->product_name }}</h3>
        <div class="card-tools">
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Back</a>
        </div>
    </div>
    <div class="card-body">
        <p>Product Code : {{ $product->product_code }}</p>
        <p>Product Category : {{ $product->category->category_name }}</p>
        <p>Product Stock : {{ $product->stock }}</p>
        <p>Product Price : {{ $product->price }}</p>
    </div>

</div>
@stop

@section('css')

@stop

@section('js')

@stop