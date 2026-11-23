<x-layout>
    <x-slot:title>Create Item</x-slot:title>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Create a New Item</h1>
        </div>

        <form action="{{ route('items.store') }}" method="POST" class="form-card">
            @csrf

            <div class="form-group">
                <label for="item_name">Item Name:</label>
                <input type="text" id="item_name" name="item_name" value="{{ old('item_name') }}" required>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" min="0" required>
            </div>

            <div class="form-group">
                <label for="entry_date">Entry Date:</label>
                <input type="date" id="entry_date" name="entry_date" value="{{ old('entry_date') }}" required>
            </div>

            <div class="form-group">
                <label for="expiration_date">Expiration Date:</label>
                <input type="date" id="expiration_date" name="expiration_date" value="{{ old('expiration_date') }}">
            </div>

            <div class="form-group">
                <label for="supplier_id">Supplier:</label>
                <select id="supplier_id" name="supplier_id" required>
                    <option value="" disabled selected>Select a supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Create Item</button>

            @if ($errors->any())
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </form>
    </div>
</x-layout>