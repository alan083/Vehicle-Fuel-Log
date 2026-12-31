@extends('layouts.app')

@section('title', 'Admin ID & Password Settings — Vehicle Fuel Log')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <span class="inline-block rounded-md bg-red-50 border border-red-200 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-[#DC2626]">
                Security &amp; Credentials
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#0B1F3A] mt-2">Admin ID &amp; Password</h1>
            <p class="text-[14px] text-slate-600 mt-1">Update your administrator login ID, email address, or password at any time.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-[14px] font-semibold text-[#0B1F3A] hover:text-[#DC2626]">
            ← Back to Admin Panel
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Update Admin ID & Profile --}}
        <form method="POST" action="{{ route('admin.profile.update') }}" class="nwr-card p-6 sm:p-7 space-y-5 border-t-4 border-t-[#0B1F3A]">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-[18px] font-bold text-[#0B1F3A]">Change Admin ID &amp; Email</h2>
                <p class="text-[13px] text-slate-500 mt-0.5">You can sign in using either your Admin ID or Email.</p>
            </div>

            <div>
                <label for="name" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">Display Name</label>
                <input type="text" name="name" id="name" required maxlength="100"
                       value="{{ old('name', $admin->name) }}" class="nwr-input">
            </div>

            <div>
                <label for="username" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">Admin ID (Username)</label>
                <input type="text" name="username" id="username" required maxlength="40"
                       value="{{ old('username', $admin->username) }}" class="nwr-input">
                <p class="text-[12px] text-slate-500 mt-1">Letters, numbers, @, dots, dashes, or underscores.</p>
            </div>

            <div>
                <label for="email" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">Admin Email</label>
                <input type="email" name="email" id="email" required maxlength="120"
                       value="{{ old('email', $admin->email) }}" class="nwr-input">
            </div>

            <div>
                <label for="profile_current_password" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
                    Current Password (to confirm) <span class="text-[#DC2626]">*</span>
                </label>
                <input type="password" name="current_password" id="profile_current_password" required
                       placeholder="Enter current password" class="nwr-input">
            </div>

            <button type="submit" class="nwr-btn nwr-btn-navy w-full">
                Update Admin ID &amp; Profile
            </button>
        </form>

        {{-- Change Password --}}
        <form method="POST" action="{{ route('admin.password.update') }}" class="nwr-card p-6 sm:p-7 space-y-5 border-t-4 border-t-[#DC2626]">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-[18px] font-bold text-[#0B1F3A]">Change Password</h2>
                <p class="text-[13px] text-slate-500 mt-0.5">Choose a strong password (minimum 6 characters).</p>
            </div>

            <div>
                <label for="current_password" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
                    Current Password <span class="text-[#DC2626]">*</span>
                </label>
                <input type="password" name="current_password" id="current_password" required
                       placeholder="Enter current password" class="nwr-input">
            </div>

            <div>
                <label for="password" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
                    New Password <span class="text-[#DC2626]">*</span>
                </label>
                <input type="password" name="password" id="password" required minlength="6"
                       placeholder="Enter new password" class="nwr-input">
            </div>

            <div>
                <label for="password_confirmation" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
                    Confirm New Password <span class="text-[#DC2626]">*</span>
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation" required minlength="6"
                       placeholder="Re-enter new password" class="nwr-input">
            </div>

            <button type="submit" class="nwr-btn nwr-btn-red w-full">
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection
