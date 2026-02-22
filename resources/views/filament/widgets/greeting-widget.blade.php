<div class="mb-6 mt-2">
    <div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 p-6">
        <div class="flex items-center justify-between gap-x-4">
            <div class="flex-1">
                @php
                    $now = \Carbon\Carbon::now()->timezone('Asia/Makassar');
                    $jam = $now->format('H');
                    if ($jam >= 5 && $jam < 11) { $sapaan = 'Selamat Pagi'; }
                    elseif ($jam >= 11 && $jam < 15) { $sapaan = 'Selamat Siang'; }
                    elseif ($jam >= 15 && $jam < 18) { $sapaan = 'Selamat Sore'; }
                    else { $sapaan = 'Selamat Malam'; }
                    
                    \Carbon\Carbon::setLocale('id');
                    $tanggal = $now->translatedFormat('d F Y');
                @endphp

                <h1 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">
                    {{ $sapaan }}, {{ auth()->user()->name ?? 'Hary' }}! 👋
                </h1>
                
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Selamat datang di <span class="text-danger-600 font-semibold">IT Asset Management - Sanga Sanga Field</span>. 
                    Hari ini adalah <span class="font-medium text-gray-700 dark:text-gray-200">{{ $tanggal }}</span>. 
                </p>
            </div>

            <div class="hidden sm:block">
                <img src="{{ asset('images/logo-pertamina.png') }}" 
                     alt="Logo Pertamina" 
                     class="h-8 w-auto opacity-30"
                     style="filter: grayscale(100%);">
            </div>
        </div>
    </div>
</div>