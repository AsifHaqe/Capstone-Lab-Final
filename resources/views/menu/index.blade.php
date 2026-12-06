@extends('layouts.app')

@section('title', 'Browse Menu')

@section('content')
<h1>Canteen Menu</h1>
<p class="muted">Browse available food, search by name, and filter by category or price.</p>

<form method="GET" action="{{ route('menu.index') }}" class="card">
    <div class="grid">
        <div>
            <label for="search">Search food</label>
            <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="e.g. Chicken Burger">
        </div>
        <div>
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="min_price">Minimum price (৳)</label>
            <input id="min_price" type="number" min="0" step="0.01" name="min_price" value="{{ request('min_price') }}" placeholder="0">
        </div>
        <div>
            <label for="max_price">Maximum price (৳)</label>
            <input id="max_price" type="number" min="0" step="0.01" name="max_price" value="{{ request('max_price') }}" placeholder="500">
        </div>
    </div>
    <div class="actions" style="margin-top:16px">
        <button type="submit">Apply filters</button>
        <a class="button secondary" href="{{ route('menu.index') }}">Clear</a>
    </div>
</form>

@if ($items->count())
    <div class="grid">
        @foreach ($items as $item)
            <article class="card">
                <span class="badge">{{ $item->category }}</span>
                <h2>{{ $item->name }}</h2>
                <div class="price">৳{{ number_format((float) $item->price, 2) }}</div>
                <p class="muted">Available to order</p>
            </article>
        @endforeach
    </div>
    <div class="pagination">{{ $items->links() }}</div>
@else
    <div class="card">No available menu items match your search or filters.</div>
@endif
@endsection
