<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Set New Password | Sales Mapping</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
    </style>
</head>
<body class="min-h-screen w-full flex bg-slate-50 lg:bg-white text-slate-900 selection:bg-orange-100 selection:text-orange-600">

    <div class="hidden lg:flex lg:w-5/12 bg-slate-900 flex-col justify-between p-12 xl:p-16 text-white fixed left-0 top-0 h-full z-10 overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-600/30 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-blue-600/20 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center shadow-lg shadow-orange-900/50">
                <i class="bi bi-geo-alt-fill text-white text-lg"></i>
            </div>
            <span class="text-xl font-bold tracking-tight">SalesMapping</span>
        </div>

        <div class="relative z-10">
            <h1 class="text-4xl xl:text-5xl font-bold mb-6 leading-tight tracking-tight">
                Secure your <br> <span class="text-orange-500">Account.</span>
            </h1>
            <p class="text-slate-400 text-lg max-w-sm leading-relaxed">
                Create a strong new password to protect your data and access the platform.
            </p>
        </div>

        <div class="relative z-10 text-sm text-slate-500 font-medium">
            &copy; {{ date('Y') }} Sales Mapping System
        </div>
    </div>

    <div class="w-full lg:w-7/12 lg:ml-[41.666667%] min-h-screen flex flex-col items-center justify-center p-4 lg:p-8 relative">

        <div class="lg:hidden absolute top-0 left-0 w-full h-64 bg-slate-900 rounded-b-[3rem] -z-10 overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/20 rounded-full blur-[80px]"></div>
        </div>

        <div class="w-full max-w-[400px] bg-white lg:bg-transparent p-8 lg:p-0 rounded-3xl shadow-2xl shadow-slate-200/50 lg:shadow-none animate-fade-in-up">

            <div class="lg:hidden flex flex-col items-center text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center mb-4 shadow-xl shadow-slate-900/20">
                    <i class="bi bi-key-fill text-orange-500 text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Reset Password</h1>
                <p class="text-sm text-slate-500 font-medium mt-1">Create your new password</p>
            </div>

            <div class="hidden lg:block mb-8">
                <h2 class="text-3xl font-bold text-slate-900 mb-2 tracking-tight">Set New Password</h2>
                <p class="text-slate-500">Please enter your email and choose a new password.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 text-sm font-medium flex items-start gap-3">
                    <i class="bi bi-exclamation-circle-fill mt-0.5 text-red-500"></i>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ request()->route('token') }}">

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-500 uppercase ml-1">Email Address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-envelope text-slate-400 group-focus-within:text-orange-500 transition-colors"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email', request()->email) }}" required autofocus
                            class="w-full h-12 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm font-medium placeholder:text-slate-400"
                            placeholder="name@company.com">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-500 uppercase ml-1">New Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-lock text-slate-400 group-focus-within:text-orange-500 transition-colors"></i>
                        </div>
                        <input type="password" name="password" required autocomplete="new-password"
                            class="w-full h-12 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm font-medium placeholder:text-slate-400"
                            placeholder="Min. 8 characters">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-500 uppercase ml-1">Confirm Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-shield-check text-slate-400 group-focus-within:text-orange-500 transition-colors"></i>
                        </div>
                        <input type="password" name="password_confirmation" required autocomplete="new-password"
                            class="w-full h-12 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm font-medium placeholder:text-slate-400"
                            placeholder="Re-enter password">
                    </div>
                </div>

                <button type="submit"
                    class="w-full h-12 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl shadow-xl shadow-slate-900/20 active:scale-[0.98] transition-all text-sm mt-4 flex items-center justify-center gap-2">
                    <span>Reset Password</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

                <div class="lg:hidden mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
                        &larr; Back to Sign In
                    </a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>