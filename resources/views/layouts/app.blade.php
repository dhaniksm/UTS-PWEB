<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') LEXVIL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f9fafb; }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <x-navbar />

    <main class="grow container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>