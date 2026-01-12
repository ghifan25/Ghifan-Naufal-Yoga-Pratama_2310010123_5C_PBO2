<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Speedshop25')</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col min-h-screen bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-gray-900 text-white shadow">
    <div class="container mx-auto flex justify-between items-center p-4">
        <a href="{{ route('home') }}" class="font-bold text-xl">Speedshop25</a>
        
        <div class="flex items-center space-x-4">
            <ul class="flex space-x-4">
                <li><a href="{{ route('home') }}" class="hover:text-yellow-400 transition">Home</a></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-yellow-400 transition">Variasi</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">Contact</a></li>
            </ul>

            <!-- Search Form  -->
            <form action="{{ route('products.index') }}" method="GET" class="ml-4">
                <input type="text" name="search" placeholder="Cari part..." 
                       value="{{ request('search') }}"
                       class="px-3 py-1 rounded text-gray-800 focus:outline-none">
                <button type="submit" class="bg-yellow-500 px-3 py-1 rounded hover:bg-yellow-600 transition">
                    Search
                </button>
            </form>
        </div>
    </div>
</nav>


    <!-- Content -->
    <main class="flex-grow py-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-4 mt-10">
        &copy; {{ date('Y') }} Katalog Speedshop25. All rights reserved.
    </footer>

</body>
</html>
