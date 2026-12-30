<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#03045e">

    <title inertia>{{ config('app.name', 'ENLOOKUP') }}</title>
    <meta name="description" content="Retrieve your officially assigned Civil Service examinee number. An official service of the Civil Service Commission Regional Office VIII.">

    <link rel="icon" href="/favicon.ico" sizes="any">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="bg-white font-sans text-slate-700 antialiased">
    @inertia
</body>
</html>