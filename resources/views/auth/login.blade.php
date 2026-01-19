<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Sign In | Sales Mapping</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Smooth Entry Animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }

        /* Modal Animation */
        .modal-enter { opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
        .modal-enter.show { opacity: 1; pointer-events: auto; }
        .modal-enter .modal-content { transform: scale(0.95); transition: transform 0.3s ease; }
        .modal-enter.show .modal-content { transform: scale(1); }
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
                Master your <br> <span class="text-orange-500">field operations.</span>
            </h1>
            <p class="text-slate-400 text-lg max-w-sm leading-relaxed">
                Precision tracking, territory management, and client analytics in one unified platform.
            </p>
        </div>

        <div class="relative z-10 text-sm text-slate-500 font-medium flex gap-6">
            <span>&copy; {{ date('Y') }} Sales Mapping</span>
            <button onclick="toggleModal(true)" class="hover:text-white transition-colors underline decoration-slate-700 underline-offset-4">Terms & Privacy</button>
        </div>
    </div>

    <div class="w-full lg:w-7/12 lg:ml-[41.666667%] min-h-screen flex flex-col items-center justify-center p-4 lg:p-8 relative">

        <div class="lg:hidden absolute top-0 left-0 w-full h-64 bg-slate-900 rounded-b-[3rem] -z-10 overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/20 rounded-full blur-[80px]"></div>
        </div>

        <div class="w-full max-w-[400px] bg-white lg:bg-transparent p-8 lg:p-0 rounded-3xl shadow-2xl shadow-slate-200/50 lg:shadow-none animate-fade-in-up">

            <div class="lg:hidden flex flex-col items-center text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center mb-4 shadow-xl shadow-slate-900/20">
                    <i class="bi bi-geo-alt-fill text-orange-500 text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Welcome Back</h1>
                <p class="text-sm text-slate-500 font-medium mt-1">Sign in to your account</p>
            </div>

            <div class="hidden lg:block mb-10">
                <h2 class="text-3xl font-bold text-slate-900 mb-2 tracking-tight">Sign In</h2>
                <p class="text-slate-500">Enter your credentials to access the dashboard.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-500 uppercase ml-1">Email Address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-envelope text-slate-400 group-focus-within:text-orange-500 transition-colors"></i>
                        </div>
                        <input type="email" name="email" required autofocus
                            class="w-full h-12 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm font-medium placeholder:text-slate-400"
                            placeholder="name@company.com">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-500 uppercase ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-lock text-slate-400 group-focus-within:text-orange-500 transition-colors"></i>
                        </div>
                        <input type="password" name="password" required
                            class="w-full h-12 pl-11 pr-4 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all text-sm font-medium placeholder:text-slate-400"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-orange-600 focus:ring-orange-600 cursor-pointer transition-colors">
                        <span class="text-sm text-slate-600 font-medium group-hover:text-slate-800 transition-colors">Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm font-bold text-orange-600 hover:text-orange-700 transition-colors">Forgot Password?</a>
                </div>

                <button type="submit"
                    class="w-full h-12 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl shadow-xl shadow-slate-900/20 active:scale-[0.98] transition-all text-sm mt-4 flex items-center justify-center gap-2">
                    <span>Sign In</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

                <div class="relative flex py-3 items-center">
                    <div class="flex-grow border-t border-slate-100"></div>
                    <span class="flex-shrink-0 mx-4 text-slate-400 text-[10px] font-bold uppercase tracking-wider">Public Access</span>
                    <div class="flex-grow border-t border-slate-100"></div>
                </div>

                <a href="{{ route('map.index') }}"
                    class="w-full h-12 bg-white border border-slate-200 hover:border-orange-200 hover:bg-orange-50 text-slate-600 hover:text-orange-700 font-bold rounded-xl transition-all text-sm flex items-center justify-center gap-2 group shadow-sm hover:shadow-md">
                    <i class="bi bi-map group-hover:scale-110 transition-transform text-lg"></i>
                    <span>View Live Map</span>
                </a>

            </form>
        </div>

        <div class="lg:hidden mt-8 text-center">
            <button onclick="toggleModal(true)" class="text-xs font-semibold text-slate-400 hover:text-slate-600 transition-colors mb-2">
                Terms & Conditions
            </button>
            <p class="text-[10px] text-slate-300">&copy; {{ date('Y') }} Sales Mapping</p>
        </div>
    </div>

    <div id="termsModal" class="modal-enter fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="toggleModal(false)"></div>
        <div class="modal-content bg-white w-full max-w-2xl rounded-2xl shadow-2xl relative z-10 flex flex-col max-h-[85vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white rounded-t-2xl">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-file-text text-orange-500"></i> Terms and Conditions
                </h3>
                <button onclick="toggleModal(false)" class="w-8 h-8 rounded-full bg-slate-50 hover:bg-slate-100 flex items-center justify-center text-slate-500 transition-colors">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>
            <div class="p-6 overflow-y-auto text-sm text-slate-600 leading-relaxed space-y-6 custom-scrollbar">
                <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl text-blue-700 text-xs font-medium">
                    Last updated: {{ date('F d, Y') }}
                </div>
                <section><h4 class="font-bold text-slate-900 mb-2">1. Introduction</h4><p>Welcome to the Sales Mapping System. By accessing or using our website and software services, you agree to be bound by these Terms and Conditions.</p></section>
                <section><h4 class="font-bold text-slate-900 mb-2">2. Authorized Use</h4><p>This system is intended solely for authorized personnel for the purpose of field operations management, client tracking, and territory mapping.</p></section>
                <section><h4 class="font-bold text-slate-900 mb-2">3. Data Privacy & Security</h4><p>We are committed to protecting your data. Client locations and sales data are stored securely.</p></section>
                <section><h4 class="font-bold text-slate-900 mb-2">4. Intellectual Property</h4><p>The Sales Mapping System is the exclusive property of the organization.</p></section>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 rounded-b-2xl flex justify-end">
                <button onclick="toggleModal(false)" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-sm transition-colors shadow-lg shadow-slate-900/20">I Understand</button>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(show) {
            const modal = document.getElementById('termsModal');
            if (show) { modal.classList.add('show'); document.body.style.overflow = 'hidden'; }
            else { modal.classList.remove('show'); document.body.style.overflow = ''; }
        }
        @if($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Access Denied',
                text: '{{ $errors->first() }}',
                confirmButtonColor: '#0f172a',
                confirmButtonText: 'Try Again',
                buttonsStyling: false,
                customClass: { popup: 'rounded-2xl shadow-xl font-sans', confirmButton: 'px-6 py-2.5 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition-colors shadow-lg shadow-slate-900/20' }
            });
        });
        @endif
    </script>
</body>
</html>