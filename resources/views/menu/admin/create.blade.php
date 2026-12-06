@extends('layouts.app')

@section('title', 'Add Menu Item')

@section('content')
<h1>Add menu item</h1>
<div class="card">
    <form method="POST" action="{{ route('admin.menu.store') }}">
        @csrf
        @include('menu.admin._form')
    </form>
</div>
@endsection
