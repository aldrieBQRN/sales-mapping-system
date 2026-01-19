@extends('layouts.admin')

@section('title', 'My Profile | Sales Mapping')
@section('header_title', 'Account Settings')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-br from-orange-400 to-orange-600"></div>
                <div class="relative z-10 -mt-2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=fff&color=f97316&size=128&font-size=0.4"
                         alt="{{ $user->name }}"
                         class="w-24 h-24 mx-auto rounded-full border-4 border-white shadow-md bg-white">
                    <h2 class="mt-3 text-xl font-bold text-slate-800">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wide">Administrator</span>
                        <span class="px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-xs font-bold uppercase tracking-wide">Active</span>
                    </div>
                    <div class="mt-6 pt-6 border-t border-slate-100 text-xs text-slate-400">
                        Member since {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Unknown' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-8">

            <form method="post" action="{{ route('profile.update') }}" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                @csrf
                @method('patch')

                <input type="hidden" name="form_type" value="profile_info">

                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Profile Information</h3>
                        <p class="text-xs text-slate-500">Update your account details and email.</p>
                    </div>
                    <i class="bi bi-person-vcard text-2xl text-slate-300"></i>
                </div>

                <div class="p-6 space-y-6">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                            class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm font-medium">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                            class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm font-medium">
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-6 rounded-xl text-sm transition-colors shadow-lg shadow-slate-900/20">
                        Save Profile
                    </button>
                </div>
            </form>

            <form method="post" action="{{ route('profile.update') }}" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                @csrf
                @method('patch')

                <input type="hidden" name="form_type" value="password_update">

                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Security</h3>
                        <p class="text-xs text-slate-500">Update your password to keep your account secure.</p>
                    </div>
                    <i class="bi bi-shield-lock text-2xl text-slate-300"></i>
                </div>

                <div class="p-6 space-y-6">
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Current Password</label>
                        <input type="password" name="current_password" id="current_password" placeholder="••••••••"
                            class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-500 uppercase mb-1.5">New Password</label>
                            <input type="password" name="password" id="password" autocomplete="new-password" placeholder="Min. 8 characters"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" placeholder="Re-enter password"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm">
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-6 rounded-xl text-sm transition-colors shadow-lg shadow-slate-900/20">
                        Update Password
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const swalConfig = {
        confirmButtonColor: '#0f172a',
        confirmButtonText: 'OK',
        customClass: {
            popup: 'rounded-2xl font-sans',
            confirmButton: 'px-6 py-2.5 bg-slate-900 text-white font-bold rounded-xl shadow-lg'
        }
    };

    @if(session('success'))
        Swal.fire({ ...swalConfig, icon: 'success', title: 'Success!', text: "{{ session('success') }}" });
    @endif

    @if($errors->any())
        Swal.fire({
            ...swalConfig,
            icon: 'error',
            title: 'Action Failed',
            html: '<ul class="text-left text-sm text-slate-600 space-y-1 list-disc pl-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
        });
    @endif
</script>
@endpush