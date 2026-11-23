<x-layout>
    <div class="container">
        <h1 class="page-title">Create New Data</h1>
        <p>Pilih jenis data yang ingin kamu tambahkan:</p>

        <div style="display: flex; gap: 16px; margin-top: 20px;">
            <a href="{{ route('suppliers.create') }}" class="nav-link" style="background-color: #1e40af; color: white;">
                + Create Supplier
            </a>

            <a href="{{ route('items.create') }}" class="nav-link" style="background-color: #1e40af; color: white;">
                + Create Item
            </a>
        </div>
    </div>
</x-layout>