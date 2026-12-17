
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Set character encoding -->
    <meta charset="UTF-8">

    <!-- Make the page responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Page title -->
    <title>{{ $title ?? 'Training Institute' }}</title>

    <!-- Load CSS and JavaScript using Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    <!-- Navigation bar -->
    <x-navbar />

    <!-- Main page content -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">

        {{ $slot }}

    </main>

    <!-- Footer -->
    <x-footer />

</body>
</html>
