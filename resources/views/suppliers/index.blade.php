<x-layout>
    <x-slot:title>Supplier List</x-slot:title>

    
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Supplier List</h1>
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary">+ Create Supplier</a>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                
                <form action="{{ route('suppliers.index') }}" method="GET" class="search-form">
                    <input 
                    type="text" 
                    name="search" 
                    placeholder="Search suppliers" 
                    class="search-input"
                    value="{{ request('search') }}">

                    <button type="submit" class="btn btn-secondary">Search</button>
                    @if (request('search'))
                        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </form>
            
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $supplier->name }}</strong></td>
                        <td>{{ $supplier->location }}</td>
                        <td>
                            <a href="{{ route('suppliers.show', $supplier->id) }}" style="color: #0d6efd; font-weight: bold; text-decoration: none;">
                                {{ $supplier->name }}
                            </a>
                        </td>
                        <td>
                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this supplier?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            <span class="badge-empty">N/A</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>