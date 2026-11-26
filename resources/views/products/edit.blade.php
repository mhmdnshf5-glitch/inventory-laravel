@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <div class="form-card">
        <h1 class="h4 mb-4">Edit barang</h1>
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @method('PUT')
            @include('products._form')
        </form>
    </div>
@endsection