{{-- resources/views/admin/products/create.blade.php --}}
@extends('layouts.admin')

@section('page-title', 'Crear Producto')

@section('content')
{{-- Header Section --}}


<div class="py-12 bg-gray-100 dark:bg-gray-900 transition-colors duration-300 min-h-screen">
    <div class="max-w-7xl mx-auto p-6 sm:p-10">
        <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 mb-4">
    <!-- Inicio -->
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition duration-200">
        <i class="fas fa-home mr-1"></i>Inicio
    </a>
    <i class="fas fa-chevron-right"></i>





    <!-- Página actual (asignaturas) -->
    <span class="text-gray-900 dark:text-white font-medium">Cursos</span>
</nav>
<div class="mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
        <div class="flex items-center mb-4 sm:mb-0">
            <div class="p-3 bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 rounded-full mr-4">
                <i class="fas fa-graduation-cap text-xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Lista de Cursos</h1>
                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">Gestiona todos los cursos del sistema educativo</p>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex space-x-3">
            <a href="{{ route('admin.products.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-700 dark:hover:bg-indigo-800 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 flex items-center">
                <i class="fas fa-plus mr-2"></i>
                Crear Curso
            </a>

            {{-- Theme Toggle Button --}}
            <button onclick="toggleTheme()"
                class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out">
                <i class="fas fa-sun dark:hidden"></i>
                <i class="fas fa-moon hidden dark:block"></i>
            </button>
        </div>
    </div>
</div>
        
        @if(session('success'))
        <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-200 px-4 py-3 rounded-lg mb-8 flex items-center gap-3 shadow-md">
            <i class="fas fa-check-circle text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Estadísticas Rápidas --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 transform transition duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Total Productos</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $products->total() }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full">
                        <i class="fas fa-boxes text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 transform transition duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Activos</p>
                        <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $products->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="p-3 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 transform transition duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Inactivos</p>
                        <p class="text-3xl font-bold text-red-600 dark:text-red-400">{{ $products->where('is_active', false)->count() }}</p>
                    </div>
                    <div class="p-3 bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400 rounded-full">
                        <i class="fas fa-times-circle text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700 transform transition duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Valor Inventario</p>
                        <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">${{ number_format($products->sum(fn($p) => $p->base_price * $p->stock)) }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-full">
                        <i class="fas fa-dollar-sign text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabla de Productos --}}
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-6 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <i class="fas fa-list text-blue-600 dark:text-blue-400 text-xl"></i>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Lista de Productos</h3>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-image"></i>
                                    Imagen
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-tag"></i>
                                    Nombre
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-barcode"></i>
                                    SKU
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-dollar-sign"></i>
                                    Precio
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-cubes"></i>
                                    Stock
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-toggle-on"></i>
                                    Estado
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-cog"></i>
                                    Acciones
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($products as $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                            <td class="px-6 py-4">
                                @if($product->primaryImage)
                                <img src="{{ $product->primaryImage->url }}"
                                    alt="{{ $product->name }}"
                                    class="w-16 h-16 object-cover rounded-lg shadow-md border-2 border-gray-200 dark:border-gray-600">
                                @else
                                <div class="w-16 h-16 bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-600 dark:to-gray-700 rounded-lg shadow-md flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400 dark:text-gray-500 text-2xl"></i>
                                </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $product->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-700 dark:text-gray-300 font-mono">{{ $product->sku }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">${{ number_format($product->base_price, 2) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $product->stock }}</span>
                                    @if($product->stock < 10)
                                        <i class="fas fa-exclamation-triangle text-red-500 dark:text-red-400" title="Stock bajo"></i>
                                        @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                    <i class="fas {{ $product->is_active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                    {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 transition-colors duration-300 flex items-center gap-1">
                                        <i class="fas fa-edit"></i>
                                        <span class="text-sm font-medium">Editar</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200 transition-colors duration-300 flex items-center gap-1">
                                            <i class="fas fa-trash-alt"></i>
                                            <span class="text-sm font-medium">Eliminar</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="p-4 bg-gray-100 dark:bg-gray-700 rounded-full">
                                        <i class="fas fa-box-open text-gray-400 dark:text-gray-500 text-5xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-lg font-medium text-gray-900 dark:text-white mb-1">No hay productos registrados</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Comienza creando tu primer producto</p>
                                    </div>
                                    <a href="{{ route('admin.products.create') }}"
                                        class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out flex items-center gap-2 mt-2">
                                        <i class="fas fa-plus"></i>
                                        Crear Primer Producto
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection