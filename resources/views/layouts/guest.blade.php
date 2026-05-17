<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Вхід — UA STEAM</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            body { background-color: #002D5E !important; font-family: 'Figtree', sans-serif; }
            .auth-card { background-color: #003a7a !important; border: 2px solid #FFD700; border-radius: 15px; color: white; }
            label { color: #FFD700 !important; }
            button { background-color: #FFD700 !important; color: #002D5E !important; font-weight: bold !important; border-radius: 5px !important; padding: 10px !important; }
            input { color: black !important; padding: 8px !important; border-radius: 5px !important; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div style="color: #FFD700; font-size: 30px; font-weight: bold; margin-bottom: 20px;">
                UA STEAM LOGIN
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 auth-card shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>