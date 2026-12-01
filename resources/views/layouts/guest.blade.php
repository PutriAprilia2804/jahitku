<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'JahitKu') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        krim: '#FAF6F0',
                        marun: '#6B1D2F',
                        marunGelap: '#4E1220',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-stone-200 text-stone-800 antialiased">
    <div class="min-h-screen max-w-[430px] mx-auto bg-krim shadow-xl flex flex-col justify-center px-6 py-8">
        <div class="text-center mb-6">
            <a href="/" class="inline-flex flex-col items-center">
                <div class="w-12 h-12 rounded-2xl bg-marun text-krim flex items-center justify-center font-bold text-lg shadow-sm mb-2">
                    JK
                </div>
                <span class="text-xl font-bold text-marun tracking-wide">JahitKu</span>
                <span class="text-xs text-stone-500 mt-0.5">Custom & Katalog Jahitan</span>
            </a>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200/80 shadow-sm">
            {{ $slot }}
        </div>
    </div>
</body>
</html>