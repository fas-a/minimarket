@extends('adminlte::page')

@section('title', 'Edit Category')

@section('content_header')
<h1>Edit Category</h1>
@stop

@section('plugins.Select2', true)
@section('plugins.Sweetalert2', true)


@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Category</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('categories.update', $category->category_id) }}" method="post">
            @csrf
            @method('PUT')
            <x-adminlte-input name="name" label="Category Name" placeholder="ex. Food"
                value="{{ old('name', $category->category_name) }}" />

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