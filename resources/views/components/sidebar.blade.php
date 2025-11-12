{{-- resources/views/components/sidebar.blade.php --}}
<aside id="sidebar" class="fixed left-0 top-16 h-[calc(100vh-4rem)] w-72 z-30 transform transition-all duration-300 ease-in-out -translate-x-full lg:translate-x-0">
    <div class="h-full backdrop-blur-md bg-white/80 dark:bg-gray-900/80 border-r border-gray-200 dark:border-gray-700 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600">

        <nav class="p-4">

            @php
            $menuItems = [
                [
                    'title' => 'Productos',
                    'icon'  => 'bi-bag',
                    'color' => 'purple',
                    'subitems' => [
                        [
                            'title' => 'Productos',
                            'icon'  => 'bi-list-ul',
                            'route' => 'admin.products.index',
                        ],
                        [
                            'title' => 'Crear Producto',
                            'icon'  => 'bi-plus-lg',
                            'route' => 'admin.products.create',
                        ],
                    ],
                ],
                [
                    'title' => 'Usuarios',
                    'icon'  => 'bi-people',
                    'color' => 'blue',
                    'subitems' => [
                        [
                            'title' => 'Usuarios',
                            'icon'  => 'bi-person-gear',
                            'route' => 'admin.dashboard', // temporal
                        ],
                    ],
                ],
                [
                    'title' => 'Conversaciones',
                    'icon'  => 'bi-chat',
                    'color' => 'green',
                    'subitems' => [
                        [
                            'title' => 'Nuevo Chat',
                            'icon'  => 'bi-chat-left-text',
                            'route' => 'admin.dashboard', // temporal
                        ],
                        [
                            'title' => 'Chats Activos',
                            'icon'  => 'bi-chat-left-dots',
                            'route' => 'admin.dashboard', // temporal
                        ],
                    ],
                ],
                [
                    'title' => 'Configuración General',
                    'icon'  => 'bi-gear',
                    'color' => 'orange',
                    'subitems' => [
                        [
                            'title' => 'Configuración',
                            'icon'  => 'bi-sliders',
                            'route' => 'admin.dashboard', // temporal
                        ],
                    ],
                ],
            ];
            @endphp

            <!-- Menú dinámico -->
            @foreach($menuItems as $index => $menu)
                <div class="mb-2">
                    <button
                        class="accordion-button group flex items-center justify-between w-full px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 hover:bg-gray-100 dark:hover:bg-gray-800"
                        data-accordion-id="{{ $index }}"
                        type="button">

                        <div class="flex items-center">
                            <div class="flex items-center justify-center w-8 h-8 bg-{{ $menu['color'] }}-100 dark:bg-{{ $menu['color'] }}-900/50 rounded-lg">
                                <i class="bi {{ $menu['icon'] }} text-{{ $menu['color'] }}-600 dark:text-{{ $menu['color'] }}-400"></i>
                            </div>
                            <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300">
                                {{ $menu['title'] }}
                            </span>
                        </div>

                        <i class="bi bi-chevron-down text-gray-400 text-xs transition-transform duration-200"></i>
                    </button>

                    <div class="accordion-content overflow-hidden transition-all duration-300 ease-in-out max-h-0" data-accordion-content="{{ $index }}">
                        <div class="space-y-1 pl-4 mt-2">

                            @foreach($menu['subitems'] as $subitem)
                                <a href="{{ route($subitem['route']) }}"
                                    class="nav-link group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 hover:bg-gray-100 dark:hover:bg-gray-800 {{ request()->routeIs($subitem['route'] . '*') ? 'bg-' . $menu['color'] . '-50 dark:bg-' . $menu['color'] . '-900/20 border-r-2 border-' . $menu['color'] . '-500' : '' }}">

                                    <div class="flex items-center justify-center w-8 h-8 bg-gray-100 dark:bg-gray-800 rounded-lg group-hover:bg-{{ $menu['color'] }}-100 dark:group-hover:bg-{{ $menu['color'] }}-900/50 transition-all duration-200">
                                        <i class="bi {{ $subitem['icon'] }} text-gray-600 dark:text-gray-400 group-hover:text-{{ $menu['color'] }}-600 dark:group-hover:text-{{ $menu['color'] }}-400"></i>
                                    </div>

                                    <span class="sidebar-text ml-3 text-gray-700 dark:text-gray-300">{{ $subitem['title'] }}</span>
                                </a>
                            @endforeach

                        </div>
                    </div>
                </div>
            @endforeach

        </nav>
    </div>
</aside>

<!-- Overlay para móvil -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-20 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>
