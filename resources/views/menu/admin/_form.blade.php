<div>
    <label for="name">Food name</label>
    <input id="name" name="name" value="{{ old('name', $menuItem->name ?? '') }}" maxlength="120" required>
</div>
<div>
    <label for="category">Category</label>
    <input id="category" name="category" value="{{ old('category', $menuItem->category ?? '') }}" maxlength="80" placeholder="Burger, Drinks, Snacks..." required>
</div>
<div>
    <label for="price">Price (৳)</label>
    <input id="price" type="number" name="price" value="{{ old('price', $menuItem->price ?? '') }}" min="0.01" step="0.01" required>
</div>
<div style="margin:16px 0">
    <label style="display:flex;align-items:center;gap:9px;font-weight:400">
        <input style="width:auto" type="checkbox" name="available" value="1" @checked(old('available', isset($menuItem) ? $menuItem->available : true))>
        Available for customers
    </label>
</div>
<div class="actions">
    <button type="submit">Save menu item</button>
    <a class="button secondary" href="{{ route('admin.menu.index') }}">Cancel</a>
</div>
