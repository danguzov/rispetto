<!DOCTYPE html>
<html lang="sr" class="kasa-root h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#050505">

    <title>{{ $title ?? 'Porudžbine' }} — Rispetto</title>

    @include('partials.favicon')
    @include('partials.site-display-fonts')
    @fonts('outfit')
    @vite(['resources/css/site.css'])
    @livewireStyles

    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-dvh bg-rispetto-bg font-sans text-base text-rispetto-text antialiased">
    {{ $slot }}

    @livewireScripts
</body>
</html>
