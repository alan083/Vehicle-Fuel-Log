<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In — Vehicle Fuel Log</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
            background-color: #0B1F3A;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-8 antialiased">
    <div class="w-full max-w-4xl bg-white rounded-[20px] overflow-hidden border border-slate-200 grid grid-cols-1 md:grid-cols-12 shadow-xl">
        {{-- Left Navy & Red Brand Panel --}}
        <div class="md:col-span-5 bg-[#0B1F3A] text-white p-8 sm:p-10 flex flex-col justify-between border-b-4 md:border-b-0 md:border-r-4 border-[#DC2626]">
            <div class="space-y-5">
                <img src="{{ asset('images/truck-logo.svg') }}" alt="Vehicle Fuel Log Truck Logo"
                     class="h-14 w-14 rounded-xl object-contain border border-white/20">
                <div>
                    <p class="text-[12px] font-semibold uppercase tracking-widest text-red-400">Restricted Access</p>
                    <h1 class="text-2xl sm:text-3xl font-bold mt-1 leading-tight">Vehicle Fuel Log</h1>
                    <p class="text-[14px] text-slate-300 mt-3 leading-relaxed">
                        Private administrator console for managing fleet vehicles, fuel entries, mileage analytics, and obsolete record cleanup.
                    </p>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-white/15 text-[12px] text-slate-300 space-y-1">
                <p class="font-semibold text-white">Single-Admin Protected System</p>
                <p>Only the authorized administrator can sign in and update credentials.</p>
            </div>
        </div>

        {{-- Right White Login Form --}}
        <div class="md:col-span-7 p-8 sm:p-10 bg-white flex flex-col justify-center">
            <div class="mb-6">
                <span class="inline-block rounded-md bg-red-50 border border-red-200 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-[#DC2626]">
                    Admin Login
                </span>
                <h2 class="text-2xl font-bold text-[#0B1F3A] mt-2">Sign in to your account</h2>
                <p class="text-[14px] text-slate-500 mt-1">Enter your Admin ID or Email and Password to continue.</p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-[13px] text-[#0B1F3A] border-l-4 border-l-[#DC2626]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="login" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
                        Admin ID or Email
                    </label>
                    <input type="text" name="login" id="login" required autofocus
                           value="{{ old('login') }}"
                           placeholder="e.g. Alan@marwadi"
                           class="w-full min-h-[46px] rounded-[10px] border border-slate-300 px-3.5 py-2.5 text-[14px] text-[#0B1F3A] focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-500/15">
                </div>

                <div>
                    <label for="password" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
                        Password
                    </label>
                    <input type="password" name="password" id="password" required
                           placeholder="Enter your password"
                           class="w-full min-h-[46px] rounded-[10px] border border-slate-300 px-3.5 py-2.5 text-[14px] text-[#0B1F3A] focus:border-[#DC2626] focus:outline-none focus:ring-2 focus:ring-red-500/15">
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1"
                               class="h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                        <span class="text-[13px] font-medium text-slate-600">Keep me signed in</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full min-h-[48px] rounded-[10px] bg-[#DC2626] text-white text-[15px] font-semibold hover:bg-[#B91C1C] transition cursor-pointer">
                    Sign In to Admin Panel
                </button>
            </form>
        </div>
    </div>
</body>
</html>
