@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<p class="text-muted">Selamat datang, {{ Auth::user()->name }}.</p>
@endsection
