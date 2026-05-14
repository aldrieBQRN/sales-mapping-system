<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sales Mapping')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .sidebar-active { background-color: #fff7ed; color: #f97316; border-right: 3px solid #f97316; }
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800" x-data="{ sidebarOpen: false }">

    <div class="lg:hidden flex items-center justify-between bg-white border-b border-slate-200 p-4 sticky top-0 z-[100] shadow-sm">
        <div class="flex items-center gap-2 font-bold text-lg text-slate-800">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-white font-bold shadow-sm">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <span class="tracking-tight">SalesMapping</span>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 hover:text-orange-600 transition-colors focus:outline-none p-1">
            <i class="bi bi-list text-2xl"></i>
        </button>
    </div>

    <div class="flex flex-col lg:flex-row min-h-screen lg:h-screen lg:overflow-hidden relative">

        <div x-show="sidebarOpen" x-cloak
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 z-[110] bg-slate-900/50 lg:hidden backdrop-blur-sm">
        </div>

        <aside
            :class="sidebarOpen ? '!translate-x-0' : ''"
            class="fixed inset-y-0 left-0 z-[120] w-64 bg-white border-r border-slate-200 transition-transform duration-300 -translate-x-full lg:relative lg:translate-x-0 shadow-2xl lg:shadow-none flex flex-col h-full">

            <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-100 shrink-0">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center text-white font-bold shadow-md">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <span class="text-lg font-bold tracking-tight text-slate-900">SalesMapping</span>
            </div>

            <nav class="flex-1 p-4 space-y-1 overflow-y-auto custom-scrollbar">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-600 hover:bg-slate-50 hover:text-orange-600 transition-colors {{ request()->routeIs('dashboard') ? 'sidebar-active shadow-sm' : '' }}">
                    <i class="bi bi-grid-1x2-fill text-lg"></i> Dashboard
                </a>
                <a href="{{ route('client-types.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-600 hover:bg-slate-50 hover:text-orange-600 transition-colors {{ request()->routeIs('client-types.*') ? 'sidebar-active shadow-sm' : '' }}">
                    <i class="bi bi-pin-map-fill text-lg"></i> Map Pin Types
                </a>
                <a href="{{ route('clients.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-600 hover:bg-slate-50 hover:text-orange-600 transition-colors {{ request()->routeIs('clients.*') ? 'sidebar-active shadow-sm' : '' }}">
                    <i class="bi bi-people-fill text-lg"></i> Client Management
                </a>

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-600 hover:bg-slate-50 hover:text-orange-600 transition-colors {{ request()->routeIs('profile.*') ? 'sidebar-active shadow-sm' : '' }}">
                    <i class="bi bi-person-badge-fill text-lg"></i> My Profile
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100 shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-sm font-medium text-red-600 rounded-xl hover:bg-red-50 transition-colors">
                        <i class="bi bi-box-arrow-right text-lg"></i> Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 w-full bg-slate-50/50 lg:h-full lg:overflow-hidden flex flex-col">
            <header class="hidden lg:block shrink-0 px-8 pt-8 pb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">@yield('header_title')</h1>
                        <p class="text-sm text-slate-500 mt-1">Manage your sales mapping data efficiently.</p>
                    </div>
                </div>
            </header>

            <div class="p-4 lg:px-8 lg:pb-8 w-full lg:flex-1 lg:overflow-y-auto custom-scrollbar relative">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>