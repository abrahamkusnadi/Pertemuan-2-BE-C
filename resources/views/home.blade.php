@extends('layout.main')

@section('title', 'Home')

@section('content')
<h1 class="text-center mb-4">Halo, ini pertemuan 2</h1>

<div class="row mb-4">
    <div class="col-5">Column 1</div>
    <div class="col">Column 2</div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="p-3 border rounded text-center">Kolom 1</div>
    </div>
    <div class="col-md-6">
        <div class="p-3 border rounded text-center">Kolom 2</div>
    </div>
    <div class="col-md-6">
        <div class="p-3 border rounded text-center">Kolom 3</div>
    </div>
        <div class="col-md-6">
        <div class="p-3 border rounded text-center">Kolom 4</div>
    </div>
</div>

<div class="box border p-3 rounded">
    <p class="highlight fw-bold text-center">Belajar bootstrap di hari selasa</p>

    <img src="{{ asset('Blu - BE - C.png') }}" width="150" alt="" class="mb-3">

    <ul class="list-group mb-3">
        <li class="list-group-item active" arie-current="true">Senin</li>
        <li class="list-group-item">Selasa</li>
        <li class="list-group-item">Rabu</li>
    </ul>

    <a href="https://youtube.com" class="btn btn-primary">Mau ke youtube</a>
    <button class="btn btn-success ms-2 btn-hover-demo">Hover me!</button>
<div>

@endsection