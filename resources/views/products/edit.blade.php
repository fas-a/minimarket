@extends('adminlte::page')

@section('title', 'Edit Product')

@section('content_header')
<h1>Edit Product</h1>
@stop

@section('plugins.Select2', true)
@section('plugins.Sweetalert2', true)

@php
    $config = [
        "title" => "Select multiple options...",
        "liveSearch" => true,
        "liveSearchPlaceholder" => "Search...",
        "showTick" => true,
        "actionsBox" => true,
    ];
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Product</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('products.update', $product->product_code) }}" method="post">
            @csrf
            @method('PUT')
            <x-adminlte-input name="product_code" label="Product Code" placeholder="ex. 234155" value="{{ old('product_code', $product->product_code) }}"/>
            <x-adminlte-input name="product_name" label="Product Name" placeholder="ex. Coca Coa" value="{{ old('product_name', $product->product_name) }}"/>
            <x-adminlte-select-bs id="selBsCategory" name="category" label="Category" :config="$config">
                <x-slot name="prependSlot">
                    <div class="input-group-text bg-gradient-red">
                        <i class="fas fa-tag"></i>
                    </div>
                </x-slot>
                <x-slot name="appendSlot">
                    <x-adminlte-button theme="outline-dark" label="Clear" icon="fas fa-lg fa-ban text-danger" />
                </x-slot>
                <option disabled selected>Choose Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->category_id }}" {{ old('category', $product->product_category) == $category->category_id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                @endforeach
            </x-adminlte-select-bs>
            <x-adminlte-input name="stock" label="Stock" placeholder="ex. 12" type="number" value="{{ old('stock', $product->stock) }}">
                <x-slot name="appendSlot">
                    <div class="input-group-text bg-dark">
                        <i class="fas fa-hashtag"></i>
                    </div>
                </x-slot>
            </x-adminlte-input>
            <x-adminlte-input name="price" label="Price" placeholder="ex. 12000" type="number" value="{{ old('price', $product->price) }}">
                <x-slot name="appendSlot">
                    <div class="input-group-text bg-dark">
                        <i class="fas fa-hashtag"></i>
                    </div>
                </x-slot>
            </x-adminlte-input>
            <div class="d-flex justify-content-end">
                <x-adminlte-button class="btn-flat confirm-submit" type="submit" label="Submit" theme="success"
                    icon="fas fa-lg fa-save" />
            </div>
        </form>
    </div>

</div>
@stop

@section('css')
@stop

@section('js')
@stop