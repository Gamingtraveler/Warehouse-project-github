<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item List</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar />

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h1 class="page-title" style="margin: 0;">Item List</h1>
            <a href="{{ route('items.create') }}" class="nav-link" style="background-color: #1e40af; color: white;">
                + Create Item
            </a>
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
                    <th>Supplier ID</th>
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
                        <td>#{{ $item->supplier_id }}</td>
                        <td><span class="badge">{{ $item->quantity }} pcs</span></td>
                        <td>{{ $item->entry_date }}</td>
                        <td>
                            @if ($item->expiration_date)
                                {{ $item->expiration_date }}
                            @else
                                <span class="badge badge-empty">N/A</span>
                            @endif
                        </td>
                        
                        <td>
                            <form action="{{ route('items.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>     
                        </td>
                    </tr>
                    
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            <span class="badge badge-empty">No items found</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>