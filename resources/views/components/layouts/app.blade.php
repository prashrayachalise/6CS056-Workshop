
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Training Institute</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-900 flex flex-col">

    <!-- Navigation Bar -->
    <x-navbar />

    <!-- Main Application Content -->
    <main class="flex-1 w-full">

        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10">

            {{ $slot }}

        </div>

    </main>

    <!-- Footer -->
    <x-footer />

</body>

</html>
