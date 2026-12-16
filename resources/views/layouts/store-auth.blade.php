<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased selection:bg-emerald-100 selection:text-emerald-900">
    <div class="min-h-screen flex flex-col justify-center py-8 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md mx-auto">
            {{ $slot }}
        </div>
        <p class="mt-8 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} {{ config('app.name') }} &bull; Built for Indian Retail Pharmacies
        </p>
    </div>
</body>
</html>
