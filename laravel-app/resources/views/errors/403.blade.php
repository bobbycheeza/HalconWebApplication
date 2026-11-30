@extends('layouts.main')
@section('content')
<h1>403 — Access denied</h1>
<p>Your account does not have permission to perform this action.</p>
<p>Contact your administrator if you believe you need access.</p>
<a href="{{ route('home') }}">Return to home</a>
@endsection
