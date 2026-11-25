<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Supplier - {{ $supplier->name }}</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .btn-back { text-decoration: none; background: #6c757d; color: #fff; padding: 8px 14px; border-radius: 5px; font-size: 14px; }
        .info-box { background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 25px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-size: 12px; text-transform: uppercase; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Detail Supplier: {{ $supplier->name }}</h2>
            <a href="{{ route('suppliers.index') }}" class="btn-back">← Kembali ke Daftar Supplier</a>
        </div>

        {{-- Kartu Informasi Profil Supplier --}}
        <div class="info-box">
            <strong>ID Supplier:</strong> #{{ $supplier->id }} <br>
            <strong>Nama Perusahaan:</strong> {{ $supplier->name }} <br>
            {{-- Sesuaikan nama kolom di bawah ini dengan kolom di tabel suppliers milikmu --}}
            <strong>Kontak / Telepon:</strong> {{ $supplier->phone ?? $supplier->contact ?? '-' }} <br>
            <strong>Alamat:</strong> {{ $supplier->address ?? '-' }}
        </div>

        {{-- Tabel Daftar Barang dari Relasi hasMany ($supplier->items) --}}
        <h3>Daftar Barang Pasokan ({{ $supplier->items->count() }} Item)</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Tanggal Masuk</th>
                    <th>Kedaluwarsa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($supplier->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>{{ $item->quantity }} pcs</td>
                        <td>{{ $item->entry_date }}</td>
                        <td>{{ $item->expiration_date ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #888; padding: 20px;">
                            Belum ada barang yang tercatat dari supplier ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>