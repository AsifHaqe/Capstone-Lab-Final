@extends('layouts.app')

@section('title', 'Admin Menu Management')

@section('content')
<div class="actions" style="justify-content:space-between;margin-bottom:18px">
    <div>
        <h1 style="margin-bottom:5px">Menu Management</h1>
        <p class="muted" style="margin:0">Add, edit, delete and control food availability.</p>
    </div>
    <a class="button" href="{{ route('admin.menu.create') }}">+ Add menu item</a>
</div>

<div class="card" style="overflow-x:auto;padding:0">
<table>
    <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Availability</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->category }}</td>
            <td>৳{{ number_format((float) $item->price, 2) }}</td>
            <td><span class="badge {{ $item->available ? '' : 'off' }}">{{ $item->available ? 'Available' : 'Unavailable' }}</span></td>
            <td>
                <div class="actions">
                    <a class="button secondary" href="{{ route('admin.menu.edit', $item) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.menu.availability', $item) }}">
                        @csrf @method('PATCH')
                        <button class="warning" type="submit">{{ $item->available ? 'Disable' : 'Enable' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" onsubmit="return confirm('Delete this menu item?')">
                        @csrf @method('DELETE')
                        <button class="danger" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No menu items yet. Add your first item.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="pagination">{{ $items->links() }}</div>
@endsection
