
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

     <!-- CSRF token for Laravel requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Training Institute</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <x-navbar />

    <main class="max-w-4xl mx-auto p-6">

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}

    </main>

</body>
</html>
