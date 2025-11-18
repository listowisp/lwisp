<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'LISTOWISP' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 bg-gradient-to-br from-slate-900 via-black to-slate-900 flex items-center justify-center">
    <div class="w-full max-w-md mx-auto px-4">
        <div class="mb-6 text-center text-slate-200">
            <div class="inline-flex items-center gap-2">
                <div class="h-9 w-9 rounded-lg bg-orange-500 flex items-center justify-center font-bold text-white">
                    LW
                </div>
                <div class="text-left">
                    <div class="text-sm uppercase tracking-wide text-slate-400">LISTOWISP</div>
                    <div class="text-xs text-slate-500">Admin Access</div>
                </div>
            </div>
        </div>

        <div class="bg-slate-900/80 border border-slate-800 rounded-xl shadow-xl shadow-black/40 p-6 backdrop-blur">
            {{ $slot }}
        </div>

        <p class="mt-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} LISTOWISP. All rights reserved.
        </p>
    </div>
</body>
</html>

