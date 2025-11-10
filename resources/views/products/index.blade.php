@extends('adminlte::page')

@section('title', 'Products')

@section('content_header')
<h1>Products</h1>
@stop

@section('plugins.Datatables', true)

@php
    $heads = [
        ['label' => 'No.', 'no-export' => true, 'width' => 5],
        'Product Code',
        'Product Name',
        'Category',
        'Stock',
        'Price',
        ['label' => 'Actions', 'no-export' => true, 'width' => 5],
    ];
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Products</h3>
        <div class="card-tools">
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">Add Product</a>
        </div>
    </div>
    <div class="card-body">
        <x-adminlte-datatable id="table1" :heads="$heads" striped hoverable with-buttons compressed>
            @foreach($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->product_code }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->category->category_name }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <a href="{{ route('products.show', $product->product_code) }}" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Detail">
                            <i class="fa fa-lg fa-fw fa-eye"></i>
                        </a>
                        <a href="{{ route('products.edit', $product->product_code) }}" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
                            <i class="fa fa-lg fa-fw fa-pen"></i>
                        </a>
                        <form action="{{ route('products.destroy', $product->product_code) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-xs btn-default text-danger mx-1 shadow confirm-submit" title="Delete">
                                <i class="fa fa-lg fa-fw fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </x-adminlte-datatable>
    </div>

</div>
@stop

@section('css')

@stop

@section('js')

@stop