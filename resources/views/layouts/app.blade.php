
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Set character encoding -->
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Make the page responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page title -->
    <title>Training Institute</title>
</head>

<body class="bg-gray-100 min-h-screen">

    <x-navbar />

    <main class="max-w-6xl mx-auto p-6">
        {{ $slot }}
    </main>

</body>
</html>
