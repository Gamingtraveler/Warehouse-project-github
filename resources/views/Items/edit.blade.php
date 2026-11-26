<x-layout>
    <x-slot:title>Edit Item</x-slot:title>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Edit Item</h1>
            <a href="{{ route('items.index') }}" class="btn-back">&larr; Back</a>
        </div>

        <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="supplier_id" class="form-label">Supplier</label>
                    <select name="supplier_id" id="supplier_id" class="form-control" required>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $item->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="item_name" class="form-label">Item Name</label>
                    <input type="text" name="item_name" id="item_name" class="form-control" 
                           value="{{ old('item_name', $item->name) }}" placeholder="Enter item name" required>
                    @error('item_name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="quantity" class="form-label">Stock (pcs)</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" 
                           value="{{ old('quantity', $item->quantity) }}" min="0" required>
                    @error('quantity') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="entry_date" class="form-label">Entry Date</label>
                    <input type="date" name="entry_date" id="entry_date" class="form-control" 
                           value="{{ old('entry_date', $item->entry_date) }}" required>
                    @error('entry_date') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full-width">
                    <label for="expiration_date" class="form-label">Expiration Date (Optional)</label>
                    <input type="date" name="expiration_date" id="expiration_date" class="form-control" 
                           value="{{ old('expiration_date', $item->expiration_date) }}">
                    @error('expiration_date') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('items.index') }}" class="btn-back">Cancel</a>
                <button type="submit" class="btn btn-primary" style="border-radius: 8px; padding: 10px 20px;">Update Item</button>
            </div>
        </form>
    </div>
</x-layout>