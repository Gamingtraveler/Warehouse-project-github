<x-layout>
    <x-slot:title>Stock Logs</x-slot:title>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Stock Logs</h1>
        </div>

        <form action="{{ route('stock-logs.index') }}" method="GET" class="search-form">
            <select name="type" class="search-input" onchange="this.form.submit()">
                <option value="">All Transactions</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stock In (Masuk)</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stock Out (Keluar)</option>
            </select>
            @if (request('type'))
                <a href="{{ route('stock-logs.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Date</th>
                    <th>Item</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $logs->firstItem() + $loop->index }}</td>
                        <td style="white-space: nowrap;">{{ $log->date }}</td>
                        <td><strong>{{ $log->item->name ?? 'Deleted Item' }}</strong></td>
                        <td>
                            @if ($log->type === 'in')
                                <span style="background:#dcfce7; color:#166534; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700;">+ IN</span>
                            @else
                                <span style="background:#fee2e2; color:#991b1b; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700;">- OUT</span>
                            @endif
                        </td>
                        <td style="white-space: nowrap; font-weight: 600;">
                            {{ $log->type === 'in' ? '+' : '-' }}{{ $log->quantity }} pcs
                        </td>
                        <td>{{ $log->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            <span class="badge-empty">N/A</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            {{ $logs->links() }}
        </div>
    </div>
</x-layout>