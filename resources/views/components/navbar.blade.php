<nav x-data="{ showNotifications: false, showProfile: false, showQuickActions: false }"
    class="fixed top-0 left-0 right-0 z-40 backdrop-blur-md bg-white/80 dark:bg-gray-900/80 border-b border-gray-200 dark:border-gray-700 transition-all duration-300 shadow-sm">

    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 relative">

            <!-- Left: Sidebar toggle + Logo -->
            <div class="flex items-center space-x-4">
                <!-- Sidebar toggle -->
                <button id="sidebar-toggle"
                    class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200 lg:hidden"
                    aria-label="Toggle sidebar">
                    <i class="bi bi-list text-xl text-gray-700 dark:text-gray-200"></i>
                </button>

                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl shadow-lg">
                        <i class="bi bi-heart-pulse text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">
                            Zydra
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Sistema Escolar</p>
                    </div>
                </div>
            </div>

            <!-- Right: Search + Buttons + Profile -->
            <div class="flex items-center space-x-3 md:space-x-4 relative">

                <!-- Search -->
                <div class="hidden md:flex items-center bg-gray-100 dark:bg-gray-800 rounded-full px-4 py-2 min-w-[250px] transition-all duration-200 focus-within:ring-2 focus-within:ring-primary-500">
                    <i class="bi bi-search text-gray-400 mr-3"></i>
                    <input type="text" placeholder="Buscar..." class="bg-transparent outline-none text-sm text-gray-700 dark:text-gray-300 flex-1">
                </div>

                <button id="themeToggle"
                    class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group relative overflow-hidden">
                    <div class="relative z-10 flex items-center justify-center">
                        <i class="bi bi-sun text-yellow-500 transition-transform group-hover:rotate-180 duration-300"></i>
                        <i class="bi bi-moon-stars text-blue-400 hidden transition-transform group-hover:-rotate-12 duration-300"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/20 to-orange-400/20 dark:from-blue-400/20 dark:to-purple-400/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full"></div>
                </button>


                <!-- Notifications -->
                <div class="relative" @click.away="showNotifications = false">
                    <button @click="showNotifications = !showNotifications"
                        class="relative p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group">
                        <i class="bi bi-bell text-gray-600 dark:text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"></i>
                        <span class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center animate-bounce-gentle">3</span>
                    </button>

                    <div x-show="showNotifications" x-transition
                        class="absolute right-0 mt-2 w-72 bg-white dark:bg-gray-800 shadow-xl rounded-xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden">
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-700 dark:text-white mb-3">Notificaciones</h3>
                            <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300 max-h-64 overflow-y-auto">
                                <li class="flex items-start space-x-2">
                                    <i class="bi bi-check-circle-fill text-green-500 mt-1"></i>
                                    <span>Hugo acaba de subir una tarea.</span>
                                </li>
                                <li class="flex items-start space-x-2">
                                    <i class="bi bi-exclamation-circle-fill text-yellow-500 mt-1"></i>
                                    <span>L. Alberto acaba de realizar un examen.</span>
                                </li>
                                <li class="flex items-start space-x-2">
                                    <i class="bi bi-info-circle-fill text-blue-500 mt-1"></i>
                                    <span>P. Putis acaba de revisar tu perfil.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="relative" @click.away="showQuickActions = false">
                    <button @click="showQuickActions = !showQuickActions"
                        class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group">
                        <i class="bi bi-lightning-charge text-gray-600 dark:text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors"></i>
                    </button>
                    <div x-show="showQuickActions" x-transition
                        class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-800 shadow-xl rounded-xl border border-gray-200 dark:border-gray-700 z-50">
                        <ul class="p-2 text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li><a href="#" class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i class="bi bi-gear mr-2"></i> Configuración rápida</a></li>
                            <li><a href="#" class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i class="bi bi-star mr-2"></i> Favoritos</a></li>
                            <li><a href="#" class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i class="bi bi-clock-history mr-2"></i> Historial</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative" @click.away="showProfile = false">
                    <button @click="showProfile = !showProfile"
                        class="flex items-center space-x-2 p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 group">
                        @if(Auth::user()->profile_image)
                        <img src="{{ asset('uploads/profile/' . Auth::user()->profile_image) }}" alt="Foto de perfil"
                            class="h-8 w-8 rounded-full object-cover">
                        @else
                        <div class="h-8 w-8 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                        </div>
                        @endif
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->name }}</p>
                        </div>
                        <i class="bi bi-chevron-down text-gray-400 text-sm transition-transform group-hover:rotate-180 duration-200"></i>
                    </button>

                    <div x-show="showProfile" x-transition
                        class="absolute right-0 mt-2 w-64 bg-white dark:bg-gray-800 shadow-xl rounded-xl border border-gray-200 dark:border-gray-700 z-50">
                        <ul class="p-2 text-sm text-gray-700 dark:text-gray-300 space-y-1">
                            <li><a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i class="bi bi-person mr-2"></i> Perfil</a></li>
                            <li><a href="#" class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i class="bi bi-gear mr-2"></i> Configuración</a></li>
                            <li><a href="#" class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i class="bi bi-wallet2 mr-2"></i> Pagos</a></li>
                            <li><a href="#" class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"><i class="bi bi-activity mr-2"></i> Actividad</a></li>
                            <li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-100 dark:hover:bg-red-900 rounded-lg"><i class="bi bi-box-arrow-right mr-2"></i> Cerrar sesión</a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>