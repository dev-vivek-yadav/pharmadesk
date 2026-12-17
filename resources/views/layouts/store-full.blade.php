<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Medical Store Website Setup' }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
</head>

<body class="min-h-screen bg-slate-50 text-slate-950 antialiased">
  <main class="w-full min-h-screen py-6">
    {{ $slot }}
  </main>
  @livewireScripts
</body>

</html>
