<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title : "Page en cours" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<x-header/>
<main>
    <!-- ALERT -->
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <x-alert-box type="error">
                {{ $error }}
            </x-alert-box><br>
        @endforeach
    @endif

    @yield("contenu")

    <div class="bg-blue-500 text-white p-4 rounded">
        Tailwind OK ✅
    </div>
</main>

<x-footer/>
</body>
</html>
