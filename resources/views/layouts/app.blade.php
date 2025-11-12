{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Variedades HAP' }} - Tu tienda de confianza</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .nav-link {
            position: relative;
            padding-bottom: 4px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #667eea;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50 antialiased">

    <!-- Header / Navegación -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <!-- Top Bar -->
            <div class="border-b border-gray-200 py-2">
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center gap-4 text-gray-600">
                        <a href="tel:+573025273138" class="flex items-center gap-2 hover:text-purple-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                            </svg>
                            <span>+57 3025273138</span>
                        </a>
                        <a href="mailto:contacto@variedadeshap.com" class="flex items-center gap-2 hover:text-purple-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                            <span>variedadeshap@gmail.com</span>
                        </a>
                    </div>
                    <div class="flex items-center gap-4">
                        @auth
                        <span class="text-gray-600">Hola, <strong class="text-purple-600">{{ auth()->user()->name }}</strong></span>
                        @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-purple-600 font-medium">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="text-purple-600 hover:text-purple-800 font-medium">Registrarse</a>
                        @endauth
                    </div>
                </div>
            </div>

           <!-- Main Navigation -->
<nav class="py-4">
    <div class="grid grid-cols-3 items-center">
        
        <!-- Logo -->
        <a href="{{ route('products.index') }}" class="flex items-center gap-3 group">
            <div class="w-12 h-12 gradient-bg rounded-lg flex items-center justify-center transform group-hover:scale-110 transition">
                <span class="text-white font-bold text-2xl">H</span>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 group-hover:text-purple-600 transition">
                    Variedades HAP
                </h1>
                <p class="text-xs text-gray-500">Tu tienda de confianza</p>
            </div>
        </a>

        <!-- ✅ Buscador (CENTRADO) -->
        <form action="{{ route('search.products') }}" method="GET" 
            class="hidden md:flex justify-center items-center gap-2 w-full max-w-xl mx-auto">

            <div class="relative w-full">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Buscar productos..."
                    class="w-full py-2 pl-10 pr-4 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                <!-- Icono lupa -->
                <svg class="w-5 h-5 text-gray-500 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M15 11a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>

            <button class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-medium transition">
                Buscar
            </button>
        </form>

        <!-- Navigation Links -->
        <div class="hidden md:flex justify-end items-center gap-8">

            <a href="{{ route('products.index') }}"
               class="nav-link text-gray-700 hover:text-purple-600 font-medium {{ request()->routeIs('products.index') ? 'active text-purple-600' : '' }}">
                Inicio
            </a>

            <a href="{{ route('products.index') }}"
               class="nav-link text-gray-700 hover:text-purple-600 font-medium {{ request()->routeIs('products.show') ? 'active text-purple-600' : '' }}">
                Productos
            </a>

            @auth
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.products.index') }}"
                   class="nav-link text-gray-700 hover:text-purple-600 font-medium {{ request()->routeIs('admin.*') ? 'active text-purple-600' : '' }}">
                    Administración
                </a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-6 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition">
                        Cerrar sesión
                    </button>
                </form>
            @endauth
        </div>

        <!-- Mobile Menu Button -->
        <button id="mobileMenuBtn" class="md:hidden p-2 rounded-lg hover:bg-gray-100 absolute right-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</nav>

            <!-- ✅ Buscador global -->

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 border-t border-gray-200">
                <div class="flex flex-col gap-2 mt-4">
                    <a href="{{ route('products.index') }}" class="px-4 py-2 hover:bg-gray-100 rounded-lg">Inicio</a>
                    <a href="{{ route('products.index') }}" class="px-4 py-2 hover:bg-gray-100 rounded-lg">Productos</a>

                    @auth
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 hover:bg-gray-100 rounded-lg">Administración</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 rounded-lg text-red-600">
                            Cerrar sesión
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="px-4 py-2 hover:bg-gray-100 rounded-lg">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 hover:bg-gray-100 rounded-lg">Registrarse</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/573001234567?text=Hola,%20tengo%20una%20consulta"
        target="_blank"
        class="whatsapp-float bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-2xl">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
        </svg>
    </a>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xl">H</span>
                        </div>
                        <h3 class="text-xl font-bold">Variedades HAP</h3>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Tu tienda de confianza para encontrar productos de calidad. Cotiza fácilmente por WhatsApp.
                    </p>
                </div>

                <!-- Links Rápidos -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Enlaces Rápidos</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white transition">Inicio</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white transition">Productos</a></li>
                        @auth
                        @if(auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-white transition">Administración</a></li>
                        @endif
                        @endauth
                    </ul>
                </div>

                <!-- Contacto -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contacto</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                            </svg>
                            <span>+57 300 123 4567</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                            </svg>
                            <span>contacto@variedadeshap.com</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                            <span>Ipiales, Nariño, Colombia</span>
                        </li>
                    </ul>
                </div>

                <!-- Horarios -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Horario de Atención</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><strong class="text-white">Lunes - Viernes:</strong> 8:00 AM - 6:00 PM</li>
                        <li><strong class="text-white">Sábados:</strong> 9:00 AM - 5:00 PM</li>
                        <li><strong class="text-white">Domingos:</strong> Cerrado</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} Variedades HAP. Todos los derechos reservados.</p>
                <p class="mt-2">Desarrollado con ❤️ en Colombia</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>