<x-layout>
    <x-slot:title>Item List</x-slot:title>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Item List</h1>
            <a href="{{ route('items.create') }}" class="btn btn-primary">+ Create Item</a>
        </div>

        <form action="{{ route('items.index') }}" method="GET" class="search-form">
            <input 
                type="text" 
                name="search" 
                placeholder="Search items" 
                class="search-input"
                value="{{ request('search') }}">

            <button type="submit" class="btn btn-secondary">Search</button>
            @if (request('search'))
                <a href="{{ route('items.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Item</th>
                    <th>Supplier</th>
                    <th>Stock</th>
                    <th>Entry Date</th>
                    <th>Expiration Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td style="white-space: nowrap;">
                            @if ($item->supplier)
                                <a href="{{ route('suppliers.show', $item->supplier->id) }}" 
                                   title="{{ $item->supplier->name }}" 
                                   style="color: #0d6efd; font-weight: bold; text-decoration: none;">
                                    #{{ $item->supplier->id }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td style="white-space: nowrap;">{{ $item->quantity }} pcs</td>
                        <td style="white-space: nowrap;">{{ $item->entry_date }}</td>
                        <td style="white-space: nowrap;">
                            @if ($item->expiration_date)
                                {{ $item->expiration_date }}
                            @else
                                <span class="badge-na">N/A</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-primary">Edit</a>
                        <td>
                            <form action="{{ route('items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            <span class="badge-empty">N/A</span>
                        </td>
                    </tr>
                @endforelse
                
            </tbody>
        </table>
    </div>
</x-layout>