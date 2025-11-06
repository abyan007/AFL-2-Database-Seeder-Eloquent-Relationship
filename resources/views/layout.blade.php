<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Biografi Saya' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">MyBio</a>
            <div class="space-x-6">
                <a href="/" class="hover:text-blue-600">Home</a>
                <a href="/about" class="hover:text-blue-600">About</a>
                <a href="/blog" class="hover:text-blue-600">Blog</a>
                <a href="/contact" class="hover:text-blue-600">Contact</a>
                <a href="/experience" class="hover:text-blue-600">Experience</a>
                <a href="/skill" class="hover:text-blue-600">Skill</a>
                <a href="/project" class="hover:text-blue-600">Project</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto mt-10 px-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-6xl mx-auto px-4 py-6 text-center">
            <p>&copy; {{ date('Y') }} MyBio | Dibuat dengan ❤️ oleh Abyan</p>
        </div>
    </footer>

</body>

</html>