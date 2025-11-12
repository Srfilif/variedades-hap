{{-- resources/views/products/search.blade.php --}}
<x-app-layout>
    <x-slot name="title">Resultados de búsqueda</x-slot>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">
                    Resultados de Búsqueda
                </h1>
                <p class="text-purple-100 text-sm md:text-base max-w-2xl mx-auto">
                    Filtra y encuentra exactamente lo que necesitas.
                </p>
            </div>
        </div>
    </div>

    <!-- CONTENIDO -->
    <div class="py-10 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-4 gap-6">

            <!-- SIDEBAR FILTROS -->
            <aside class="col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-5">

                    <form action="{{ route('search.products') }}" method="GET" class="space-y-5">

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Buscar</label>
                            <input type="text" name="search"
                                   class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                   placeholder="Buscar producto..."
                                   value="{{ request('search') }}">
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Precio</label>
                            <div class="grid grid-cols-2 gap-2 mt-1">
                                <input type="number" name="min_price"
                                       placeholder="Min"
                                       value="{{ request('min_price') }}"
                                       class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                                <input type="number" name="max_price"
                                       placeholder="Max"
                                       value="{{ request('max_price') }}"
                                       class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Disponibilidad</label>
                            <select name="is_active"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                                <option value="">Todos</option>
                                <option value="1" @selected(request('is_active') == "1")>Activos</option>
                                <option value="0" @selected(request('is_active') == "0")>Inactivos</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Variaciones</label>
                            <select name="has_variations"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                                <option value="">Todos</option>
                                <option value="1" @selected(request('has_variations') == "1")>Con variaciones</option>
                                <option value="0" @selected(request('has_variations') == "0")>Sin variaciones</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-gray-700">Ordenar por</label>
                            <select name="sort"
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
                                <option value="">Por defecto</option>
                                <option value="price_asc" @selected(request('sort') == "price_asc")>Precio: menor a mayor</option>
                                <option value="price_desc" @selected(request('sort') == "price_desc")>Precio: mayor a menor</option>
                                <option value="newest" @selected(request('sort') == "newest")>Más nuevos</option>
                                <option value="oldest" @selected(request('sort') == "oldest")>Más antiguos</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                            Aplicar filtros
                        </button>

                        @if(request()->anyFilled(['search','min_price','max_price','is_active','has_variations','sort']))
                            <a href="{{ route('search.products') }}"
                               class="w-full text-center block bg-red-100 hover:bg-red-200 text-red-600 font-semibold py-2 px-4 rounded-lg transition">
                                Limpiar filtros
                            </a>
                        @endif
                    </form>

                </div>
            </aside>

            <!-- RESULTADOS -->
            <main class="col-span-1 lg:col-span-3">
                <h4 class="text-xl font-bold mb-6 text-gray-800">
                    Resultados para: <span class="text-purple-600">{{ request('search') }}</span>
                </h4>

                @if ($products->count() == 0)
                    <div class="bg-white p-10 text-center rounded-xl shadow-md">
                        <h3 class="text-xl font-bold text-gray-700 mb-2">No se encontraron resultados</h3>
                        <p class="text-gray-500">Intenta con otros filtros o palabras clave</p>
                    </div>
                @endif

                <!-- GRID PRODUCTOS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <a href="{{ route('products.show', $product->id) }}" class="block relative">
                                @if($product->primaryImage)
                                    <img src="{{ $product->primaryImage->url }}"
                                         class="w-full h-48 object-cover">
                                @endif

                                @if($product->stock > 0)
                                    <span class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                                        Disponible
                                    </span>
                                @else
                                    <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                        Agotado
                                    </span>
                                @endif
                            </a>

                            <div class="p-4">
                                <h3 class="font-bold text-base mb-2 line-clamp-2">
                                    <a href="{{ route('products.show', $product->id) }}" class="hover:text-purple-600">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <p class="text-sm text-gray-500 mb-2">SKU: {{ $product->sku }}</p>

                                <p class="text-xl font-bold text-purple-600 mb-4">
                                    ${{ number_format($product->base_price, 2) }}
                                </p>

                                <a href="{{ route('products.show', $product->id) }}"
                                   class="w-full block text-center bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg transition font-semibold">
                                    Ver detalles
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($products->hasPages())
                    <div class="mt-8">
                        <div class="bg-white rounded-lg shadow-sm p-4">
                            {{ $products->links() }}
                        </div>
                    </div>
                @endif

            </main>
        </div>
    </div>

</x-app-layout>
