<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Telyu Voice - Platform Aspirasi Telkom University')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .bg-telyu-maroon {
            background-color: #900A22;
        }
        .text-telyu-maroon {
            color: #900A22;
        }
        .border-telyu-maroon {
            border-color: #900A22;
        }
        .bg-telyu-gold {
            background-color: #D4AF37;
        }
        .text-telyu-gold {
            color: #D4AF37;
        }
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Entrance Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes scaleUp {
            from {
                opacity: 0;
                transform: scale(0.96);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-fade-in {
            opacity: 0;
            animation: fadeIn 0.6s ease-out forwards;
        }

        .animate-scale-up {
            opacity: 0;
            animation: scaleUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Staggered Delays */
        .delay-75 { animation-delay: 75ms; }
        .delay-100 { animation-delay: 100ms; }
        .delay-150 { animation-delay: 150ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        .delay-400 { animation-delay: 400ms; }
        .delay-500 { animation-delay: 500ms; }
    </style>
</head>
<body class="flex flex-col h-full text-slate-800 antialiased">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 border-b border-slate-100 bg-white/80 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" class="flex items-center space-x-2 group">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-red-700 to-red-500 text-white shadow-md shadow-red-500/20 group-hover:scale-105 transition-transform duration-200">
                            <i data-lucide="mic" class="h-5 w-5"></i>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-slate-900">
                            Telyu<span class="text-red-700">Voice</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                            Dashboard
                        </a>
                        @if(Auth::user()->isAdmin() || Auth::user()->isStaff())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-100 transition-colors flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="h-4 w-4"></i> Admin Panel
                            </a>
                        @endif
                        
                        <!-- Profile/Logout Dropdown -->
                        <div class="relative flex items-center gap-3 border-l border-slate-200 pl-4">
                            <div class="hidden sm:flex flex-col text-right">
                                <span class="text-xs font-semibold text-slate-950">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] text-slate-500 capitalize">{{ Auth::user()->role }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Logout">
                                    <i data-lucide="log-out" class="h-5 w-5"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-950 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-red-700 to-red-600 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-red-500/10 hover:shadow-red-500/20 hover:brightness-110 transition-all">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        <!-- Flash Messages -->
        @if(session('success') || session('error'))
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-4">
                @if(session('success'))
                    <div class="flex items-center gap-3 rounded-xl border border-emerald-100 bg-emerald-50 p-4 text-emerald-800 shadow-sm animate-fade-in">
                        <i data-lucide="check-circle" class="h-5 w-5 shrink-0 text-emerald-600"></i>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-center gap-3 rounded-xl border border-rose-100 bg-rose-50 p-4 text-rose-800 shadow-sm animate-fade-in">
                        <i data-lucide="alert-triangle" class="h-5 w-5 shrink-0 text-rose-600"></i>
                        <p class="text-sm font-medium">{{ session('error') }}</p>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-100 bg-white py-8">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-xs text-slate-500">&copy; {{ date('Y') }} Telyu Voice. Dikembangkan untuk Telkom University. All rights reserved.</p>
        </div>
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
