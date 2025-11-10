@extends('adminlte::page')

@section('title', 'Categories')

@section('content_header')
<h1>Categories</h1>
@stop

@section('plugins.Datatables', true)

@php
    $heads = [
        ['label' => 'No.', 'no-export' => true, 'width' => 5],
        'Name',
        ['label' => 'Actions', 'no-export' => true, 'width' => 5],
    ];
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Categories</h3>
        <div class="card-tools">
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">Add Category</a>
        </div>
    </div>
    <div class="card-body">
        <x-adminlte-datatable id="table1" :heads="$heads" striped hoverable with-buttons compressed>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->category_name }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category->category_id) }}" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit">
                            <i class="fa fa-lg fa-fw fa-pen"></i>
                        </a>
                        <form action="{{ route('categories.destroy', $category->category_id) }}" method="POST" class="d-inline confirm-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete">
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