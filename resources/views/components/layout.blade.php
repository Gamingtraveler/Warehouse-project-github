<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Project</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 p-6">

    <!-- Header / Navbar Kustom Proyekmu -->
<!-- Header / Navbar Kustom Proyekmu -->
    <nav class="bg-white p-4 shadow rounded mb-6 flex items-center gap-6">
        <a href="/home" class="text-xl font-bold hover:text-blue-600">Home</a>
        <a href="/suppliers" class="font-semibold text-gray-600 hover:text-blue-600">suppliers</a>
        <a href="/items" class="font-semibold text-gray-600 hover:text-blue-600">Items</a>
    </nav>

    <!-- Tempat konten halaman home akan disisipkan -->
    <main class="max-w-4xl mx-auto">
        {{ $slot }}
    </main>

</body>
</html>