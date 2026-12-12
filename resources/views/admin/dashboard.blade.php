@extends('layouts.app')

@section('title', 'Admin')
@section('main_class', 'wide')

@section('content')
    <div class="card">
        <h1>Admin area</h1>
        <p>Only users with the <strong>admin</strong> role can see this page.</p>
    </div>
@endsection
