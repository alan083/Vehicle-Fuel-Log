<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Vehicle Fuel Log — Admin Portal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
        }
        .nwr-container {
            max-width: 1220px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 24px;
            padding-right: 24px;
        }
        .nwr-card {
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(11, 31, 58, 0.04);
        }
        .nwr-input {
            width: 100%;
            min-height: 44px;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            background-color: #FFFFFF;
            padding: 9px 14px;
            font-size: 14px;
            color: #0B1F3A;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .nwr-input:focus {
            outline: none;
            border-color: #DC2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }
        .nwr-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.15s ease;
            cursor: pointer;
            text-decoration: none;
        }
        .nwr-btn-red {
            background-color: #DC2626;
            color: #FFFFFF;
            border: 1px solid #DC2626;
        }
        .nwr-btn-red:hover {
            background-color: #B91C1C;
            border-color: #B91C1C;
        }
        .nwr-btn-navy {
            background-color: #0B1F3A;
            color: #FFFFFF;
            border: 1px solid #0B1F3A;
        }
        .nwr-btn-navy:hover {
            background-color: #163561;
            border-color: #163561;
        }
        .nwr-btn-white {
            background-color: #FFFFFF;
            color: #0B1F3A;
            border: 1px solid #CBD5E1;
        }
        .nwr-btn-white:hover {
            background-color: #F1F5F9;
            border-color: #0B1F3A;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased">
    {{-- Top Red Accent Strip --}}
    <div class="h-1.5 bg-[#DC2626] w-full"></div>

    <header class="bg-[#0B1F3A] text-white sticky top-0 z-30 border-b border-slate-800">
        <div class="nwr-container">
            <div class="flex flex-wrap items-center justify-between gap-4 py-3.5">
                <div class="flex items-center gap-7">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/truck-logo.svg') }}" alt="Vehicle Fuel Log Truck Logo"
                             class="h-10 w-10 rounded-[10px] object-contain shrink-0 border border-white/20">
                        <div>
                            <span class="block text-[17px] font-bold tracking-tight leading-tight text-white">Vehicle Fuel Log</span>
                            <span class="block text-[11px] font-medium uppercase tracking-wider text-slate-300">Admin Fleet Console</span>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-[14px] font-medium">
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#DC2626] text-white font-semibold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            Admin Panel
                        </a>
                        <a href="{{ route('fuel-logs.index') }}"
                           class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('home', 'fuel-logs.*') ? 'bg-[#DC2626] text-white font-semibold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            Fuel Logs
                        </a>
                        <a href="{{ route('vehicles.index') }}"
                           class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('vehicles.*') ? 'bg-[#DC2626] text-white font-semibold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            Vehicles
                        </a>
                        <a href="{{ route('admin.settings') }}"
                           class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('admin.settings') ? 'bg-[#DC2626] text-white font-semibold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            ID &amp; Password
                        </a>
                    </nav>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('fuel-logs.create') }}"
                       class="nwr-btn nwr-btn-red min-h-[38px] px-4 text-[13px]">
                        + Log Fuel
                    </a>
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center justify-center min-h-[38px] px-3.5 rounded-[10px] border border-white/25 bg-white/10 text-[13px] font-semibold text-white hover:bg-white/20 transition cursor-pointer">
                                Logout ({{ Auth::user()->username ?? Auth::user()->name }})
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            {{-- Mobile Nav --}}
            <div class="flex md:hidden flex-wrap gap-2 pb-3 text-[13px] font-medium">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#DC2626] text-white' : 'bg-white/10 text-slate-200' }}">Admin Panel</a>
                <a href="{{ route('fuel-logs.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('home', 'fuel-logs.*') ? 'bg-[#DC2626] text-white' : 'bg-white/10 text-slate-200' }}">Fuel Logs</a>
                <a href="{{ route('vehicles.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('vehicles.*') ? 'bg-[#DC2626] text-white' : 'bg-white/10 text-slate-200' }}">Vehicles</a>
                <a href="{{ route('admin.settings') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.settings') ? 'bg-[#DC2626] text-white' : 'bg-white/10 text-slate-200' }}">ID &amp; Password</a>
            </div>
        </div>
    </header>

    <main class="flex-1 py-8 sm:py-10">
        <div class="nwr-container">
            @if (session('success'))
                <div class="mb-6 rounded-[12px] border border-[#0B1F3A] bg-white px-5 py-3.5 text-[14px] text-[#0B1F3A] flex items-center justify-between gap-4 border-l-4 border-l-[#DC2626]">
                    <div class="flex items-center gap-2.5">
                        <span class="font-bold text-[#DC2626]">SUCCESS:</span>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-[12px] font-semibold text-[#0B1F3A] hover:text-[#DC2626]">
                        Dismiss
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-[12px] border border-red-300 bg-red-50 px-5 py-4 text-[14px] text-red-900">
                    <p class="font-bold mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-[13px]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white mt-auto">
        <div class="nwr-container py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-[13px] text-slate-500">
            <div class="flex items-center gap-2.5">
                <span class="inline-block h-2.5 w-2.5 rounded-full bg-[#DC2626]"></span>
                <span class="font-semibold text-[#0B1F3A]">Vehicle Fuel Log</span>
                <span>• Navy, White &amp; Red Admin Edition</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#DC2626]">Admin Panel</a>
                <a href="{{ route('admin.settings') }}" class="hover:text-[#DC2626]">Change Credentials</a>
                <span class="font-semibold text-[#0B1F3A]">Alan Thomas</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
