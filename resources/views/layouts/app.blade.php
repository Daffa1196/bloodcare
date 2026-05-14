<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodCare</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-red-50 via-white to-red-100 min-h-screen">

<nav class="bg-white/80 backdrop-blur-md border-b border-red-100 sticky top-0 shadow-sm">

    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

        <div class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-2xl bg-red-500 flex items-center justify-center shadow-lg">
                <span class="text-white text-2xl">❤</span>
            </div>

            <div>
                <h1 class="text-2xl font-black text-red-600">
                    BloodCare
                </h1>

                <p class="text-sm text-gray-500">
                    Donor Darah Digital
                </p>
            </div>

        </div>

        <a href="/donors/create"
            class="bg-gradient-to-r from-red-500 to-rose-500 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg hover:scale-105 transition">
            + Tambah Donor
        </a>

    </div>

</nav>

<div class="container mx-auto px-6 py-10">
    @yield('content')
</div>
<footer class="text-center py-8 text-gray-500">
    © 2026 BloodCare — Made by Daffa Rizky Novenda
</footer>
</body>
</html>