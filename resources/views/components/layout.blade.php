<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Project</title>
    @vite('resources/css/app.css')
</head>
<body>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif 

    <!-- Reusable navbar component -->
    <x-navbar />

    <!-- Page-specific content will be injected into $slot -->
    <main>
        {{ $slot }}
    </main>

</body>
</html>