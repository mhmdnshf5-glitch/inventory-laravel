@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="form-card">
        <h1 class="h4 mb-4">Tambah barang</h1>
        <form action="{{ route('products.store') }}" method="POST">
            @include('products._form')
        </form>
    </div>
@endsection