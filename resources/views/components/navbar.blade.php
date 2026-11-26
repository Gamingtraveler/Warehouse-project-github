<nav class="navbar">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand">Warehouse Project</a>
        <ul class="navbar-nav">
            @if (!request()->routeIs('home'))
                <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Home</a></li>
            @endif

            @if (!request()->routeIs('suppliers.index'))
                <li class="nav-item"><a href="{{ route('suppliers.index') }}" class="nav-link">Suppliers</a></li>
            @endif

            @if (!request()->routeIs('items.index'))
                <li class="nav-item"><a href="{{ route('items.index') }}" class="nav-link">Items</a></li>
            @endif

            @if (!request()->routeIs('stock-logs.index'))
                <li class="nav-item"><a href="{{ route('stock-logs.index') }}" class="nav-link">Stock Logs</a></li>
            @endif
        </ul>
    </div>
</nav>