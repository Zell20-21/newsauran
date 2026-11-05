<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data penilaian tidak tersedia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-stone-50 px-4 text-stone-900 flex items-center justify-center">
    <main class="w-full max-w-lg border border-stone-300 bg-white p-6 sm:p-8" role="alert">
        <h1 class="text-xl font-bold">Data penilaian tidak dapat dimuat</h1>
        <p class="mt-2 text-sm leading-6 text-stone-700">
            Sambungan ke basis data sedang bermasalah. Data contoh tidak ditampilkan agar tidak dianggap sebagai hasil penilaian resmi.
        </p>
        <div class="mt-5 flex flex-wrap gap-3">
            <button type="button" onclick="window.location.reload()"
                    class="min-h-11 rounded-lg bg-scout-primary px-4 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-scout-primary">
                Coba lagi
            </button>
            <a href="{{ route('home') }}"
               class="min-h-11 rounded-lg border border-stone-400 px-4 py-2 text-sm font-semibold text-stone-800 inline-flex items-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-scout-primary">
                Kembali ke beranda
            </a>
        </div>
    </main>
</body>
</html>
