<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow-md p-4">
        <div class="container mx-auto flex justify-between">
            <a href="/" class="font-bold text-xl">Perpustakaan</a>
            <div>
                @auth
                <form action="{{ route('search.global') }}" method="GET" class="d-flex" style="margin-left:auto;">
                    <input type="text" name="q" class="form-control me-2" placeholder="Cari buku atau member..." required>
                    <button type="submit" class="btn btn-outline-success">Cari</button>
                </form>

                    <a href="{{ route('dashboard') }}" class="px-3">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-500">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3">Login</a>
                    <a href="{{ route('register') }}" class="px-3">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-6">
        @yield('content')
    </main>
</body>
</html>
