<x-layout>
    <div class="p-6 max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Manajemen Barang (Item)</h1>

        <!-- Formulir Tambah Barang -->
        <div class="bg-white shadow-md p-6 rounded-lg mb-8">
            <h2 class="text-lg font-semibold mb-4">New Item</h2>
            
            <form action="/items" method="POST" class="grid grid-cols-2 gap-4">
                @csrf 
                
                <div>
                    <label class="block text-sm text-gray-600 mb-1"> Supplier</label>
                    <select name="supplier_id" required class="border border-gray-300 p-2 rounded w-full">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1"> Item Name</label>
                    <input type="text" name="item_name" required class="border border-gray-300 p-2 rounded w-full">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Quantity</label>
                    <input type="number" name="quantity" required class="border border-gray-300 p-2 rounded w-full">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Entry Date</label>
                    <input type="date" name="entry_date" required class="border border-gray-300 p-2 rounded w-full">
                </div>
                
                <div>
                    <label class="block text-sm text-gray-600 mb-1">EXP (Opsional)</label>
                    <input type="date" name="expiration_date" class="border border-gray-300 p-2 rounded w-full">
                </div>

                <div class="col-span-2 mt-2">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 w-full">
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Barang -->
        <h2 class="text-lg font-semibold mb-4">List Items available</h2>
        <div class="grid md:gr  id-cols-2 gap-4">
            @foreach ($items as $item)
                <div class="bg-white shadow p-4 rounded border-l-4 border-green-500">
                    <h3 class="font-bold text-lg">{{ $item->item_name }}</h3>
                    <p class="text-gray-600 text-sm">Supplier: <span class="font-semibold">{{ $item->supplier->name ?? 'none' }}</span></p>
                    <p class="text-gray-600 text-sm">Stock: {{ $item->quantity }}</p>
                    <p class="text-gray-600 text-sm">Entry Date: {{ $item->entry_date }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>