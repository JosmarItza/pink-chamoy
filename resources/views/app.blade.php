<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#E4007C">
        
        <link rel="icon" type="image/png" sizes="512x512" href="/pwa-512x512.png">
        <link rel="apple-touch-icon" href="/pwa-512x512.png">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;800;900&display=swap" rel="stylesheet">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
        <link rel="manifest" href="/build/manifest.webmanifest">
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
