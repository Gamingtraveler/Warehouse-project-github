<x-layout>
    <x-slot:title>Create Supplier</x-slot:title>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Create a New Supplier</h1>
        </div>

        <form action="{{ route('suppliers.store') }}" method="POST" class="form-card">
            @csrf

            <div class="form-group">
                <label for="name">Supplier Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" value="{{ old('location') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Create Supplier</button>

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