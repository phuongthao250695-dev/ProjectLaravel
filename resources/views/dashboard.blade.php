@extends('layouts.app')

@section('title', 'Dashboard')
@section('main_class', 'wide')

@section('content')
    <div class="card">
        <h1>Dashboard</h1>
        <p>Hello, <strong>{{ auth()->user()->name }}</strong>! You are logged in.</p>
        <p class="muted">Role: {{ auth()->user()->role->label() }}</p>
    </div>
@endsection
