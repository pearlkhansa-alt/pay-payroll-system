<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Payroll App' }}</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@300;400;500;600&family=Lexend+Mega:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-deca { font-family: 'Lexend Deca', sans-serif; }
        .font-mega { font-family: 'Lexend Mega', sans-serif; }

        /* animasi PAY */
        @keyframes floatPay {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-4px); }
            100% { transform: translateY(0px); }
        }

        .pay-animate {
            animation: floatPay 3s ease-in-out infinite;
        }
        
.logo-pay{
    font-family:'Lexend Mega', sans-serif;
    font-size:56px;
    font-weight:900;
    letter-spacing:-6px;
    color:#000000;
    display:inline-block;
    animation: floatPay 3s ease-in-out infinite;
}

    @keyframes floatPay {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
        100% { transform: translateY(0px); }
    }
    </style>
</head>

<body class="bg-[#F8EDE3] font-deca antialiased">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-52 bg-[#F8EDE3] p-4 flex flex-col gap-4 sticky top-0 h-screen">

        <!-- LOGO -->
        <div class="bg-white rounded-xl h-24 flex items-center justify-center shadow-sm">
            <span class="logo-pay">
    PAY
</span>
 </div>

        <!-- DASHBOARD -->
        <a href="{{ route('dashboard') }}"
           class="nav-item relative rounded-xl p-4 text-white flex items-end transition-all duration-500
           {{ request()->routeIs('dashboard') 
                ? 'h-40 scale-105' 
                : 'h-20' }}"
           style="background-color:#FD3D01">

            <div>
                <p class="text-[10px] opacity-70">01</p>
                <h2 class="text-xl font-semibold">Dashboard</h2>
            </div>

            <div class="absolute right-4 top-4 w-3 h-3 rounded-full bg-white transition-all duration-300
            {{ request()->routeIs('dashboard') ? 'opacity-100' : 'opacity-0' }}">
            </div>
        </a>

        <!-- KARYAWAN -->
        <a href="{{ route('karyawan.index') }}"
           class="nav-item relative rounded-xl p-4 text-white flex items-end transition-all duration-500
           {{ request()->routeIs('karyawan.*') 
                ? 'h-40 scale-105' 
                : 'h-20' }}"
           style="background-color:#5601CB">

            <div>
                <p class="text-[10px] opacity-70">02</p>
                <h2 class="text-xl font-semibold">Karyawan</h2>
            </div>

            <div class="absolute right-4 top-4 w-3 h-3 rounded-full bg-white transition-all duration-300
            {{ request()->routeIs('karyawan.*') ? 'opacity-100' : 'opacity-0' }}">
            </div>
        </a>

        <!-- GAJI -->
        <a href="{{ route('gaji.index') }}"
           class="nav-item relative rounded-xl p-4 text-white flex items-end transition-all duration-500
           {{ request()->routeIs('gaji.*') 
                ? 'h-40 scale-105' 
                : 'h-20' }}"
           style="background-color:#2330F9">

            <div>
                <p class="text-[10px] opacity-70">03</p>
                <h2 class="text-xl font-semibold">Penggajian</h2>
            </div>

            <div class="absolute right-4 top-4 w-3 h-3 rounded-full bg-white transition-all duration-300
            {{ request()->routeIs('gaji.*') ? 'opacity-100' : 'opacity-0' }}">
            </div>
        </a>

        <!-- USER CARD -->
        <div class="mt-auto bg-white rounded-xl p-4 shadow-sm font-deca">

            <div class="flex items-center gap-3 mb-4">

                <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center font-bold text-orange-500">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <p class="font-medium text-sm text-neutral-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-neutral-400">
                        {{ auth()->user()->role_as == 0 ? 'HRD / Admin' : 'Karyawan' }}
                    </p>
                </div>

            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-full bg-black text-white rounded-2xl py-3 text-sm font-medium hover:scale-105 transition-all duration-300">
                    Logout
                </button>
            </form>

        </div>

    </aside>

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col">

    <!-- TOPBAR WRAPPER (BIAR ADA JARAK DARI SIDEBAR) -->
    <div class="p-4 pb-0">
        
           @php
            $topbarColor = '#FD3D01';

            if (request()->routeIs('karyawan.*')) {
                $topbarColor = '#5701CD';
            } elseif (request()->routeIs('gaji.*')) {
                $topbarColor = '#232FF9';
            }
        @endphp

        <header class="h-16 flex items-center justify-between px-6 font-deca text-white rounded-2xl shadow-md transition-all duration-300"
    style="background-color: {{ $topbarColor }}">

            <h1 class="text-xl font-semibold text-white">
                {{ $title ?? 'Dashboard' }}
            </h1>

            <span class="text-sm text-white">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 p-6 overflow-auto font-deca">
            @yield('content')
        </main>

    </div>

</div>

<script>
const navItems = document.querySelectorAll(".nav-item");

navItems.forEach(item => {
    item.addEventListener("mouseenter", () => {
        navItems.forEach(nav => {
            nav.classList.remove("h-40", "scale-105");
            nav.classList.add("h-20");
        });

        item.classList.remove("h-20");
        item.classList.add("h-40", "scale-105");
    });
});
</script>

</body>
</html>