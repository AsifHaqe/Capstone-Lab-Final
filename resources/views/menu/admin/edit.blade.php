@extends('layouts.app')

@section('title', 'Edit Menu Item')

@section('content')
<h1>Edit menu item</h1>
<div class="card">
    <form method="POST" action="{{ route('admin.menu.update', $menuItem) }}">
        @csrf
        @method('PUT')
        @include('menu.admin._form')
    </form>
</div>
@endsection
