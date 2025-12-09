@extends('layout.main')

@section('title', 'Contact Us')

@section('content')
    <form method="POST" action="/contact-us" >
        @csrf
        <input type="text" name="name" placeholder="Enter your name">
        <button type="submit">Submit</button>
    </form>
@endsection