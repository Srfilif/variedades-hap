{{-- resources/views/products/index.blade.php --}}
<x-app-layout>
    <x-slot name="title">Productos</x-slot>
    
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">
                    Nuestros Productos
                </h1>
                <p class="text-purple-100 text-sm md:text-base max-w-2xl mx-auto">
                    Encuentra los mejores productos con envío gratis y garantía incluida
                </p>
            </div>
        </div>
    </div>
    
    <!-- Badges de Confianza -->
    <div class="bg-white border-b border-gray-200 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center items-center gap-4 md:gap-8 text-xs md:text-sm">
                <div class="flex items-center gap-2 text-gray-700">
                    <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="font-semibold">Envío Gratis</span>
                </div>
                <div class="flex items-center gap-2 text-gray-700">
                    <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-semibold">Contraentrega en Ipiales</span>
                </div>
                <div class="flex items-center gap-2 text-gray-700">
                    <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="font-semibold">Garantía y Devoluciones</span>
                </div>
                <div class="flex items-center gap-2 text-gray-700">
                    <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="font-semibold">Soporte 24/7</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Productos -->
    <div class="py-8 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Filtros y Búsqueda (Opcional - Puedes descomentar si lo necesitas) -->
            {{-- <div class="mb-6 bg-white rounded-lg shadow-sm p-4">
                <div class="flex flex-wrap gap-3 items-center justify-between">
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" 
                               placeholder="Buscar productos..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm">
                    </div>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-sm">
                        <option>Todos los productos</option>
                        <option>Precio: Menor a Mayor</option>
                        <option>Precio: Mayor a Menor</option>
                        <option>Más recientes</option>
                    </select>
                </div>
            </div> --}}
            
            <!-- Grid de Productos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                @forelse($products as $product)
                    <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col">
                        <!-- Imagen del Producto -->
                        <a href="{{ route('products.show', $product->id) }}" class="block relative overflow-hidden group">
                            @if($product->primaryImage)
                                <img src="{{ $product->primaryImage->url }}" 
                                     alt="{{ $product->name }}"
                                     class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- Badge de Stock -->
                            @if($product->stock > 0)
                                <div class="absolute top-2 right-2">
                                    <span class="px-2 py-1 bg-green-500 text-white text-xs font-bold rounded-full shadow-lg">
                                        Disponible
                                    </span>
                                </div>
                            @else
                                <div class="absolute top-2 right-2">
                                    <span class="px-2 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                        Agotado
                                    </span>
                                </div>
                            @endif
                        </a>
                        
                        <!-- Contenido del Producto -->
                        <div class="p-4 flex-1 flex flex-col">
                            <!-- Nombre -->
                            <h3 class="text-base font-bold mb-2 line-clamp-2 min-h-[3rem]">
                                <a href="{{ route('products.show', $product->id) }}" 
                                   class="hover:text-purple-600 transition-colors">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            <!-- Descripción -->
                            @if($product->description)
                                <p class="text-gray-600 text-xs mb-3 line-clamp-2 flex-1">
                                    {{ $product->description }}
                                </p>
                            @endif
                            
                            <!-- SKU -->
                            <div class="mb-3">
                                <span class="text-xs text-gray-500">SKU: {{ $product->sku }}</span>
                            </div>
                            
                            <!-- Precio y Botón -->
                            <div class="mt-auto">
                                <div class="flex items-center justify-between mb-3">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-0.5">Precio desde:</p>
                                        <span class="text-xl font-bold text-purple-600">
                                            ${{ number_format($product->base_price, 2) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Botones de Acción -->
                                <div class="space-y-2">
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold py-2.5 px-4 rounded-lg transition-all duration-200 flex items-center justify-center gap-2 text-sm shadow-md hover:shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Ver Detalles
                                    </a>
                                    
                                    <!-- Características Rápidas -->
                                    <div class="flex items-center justify-center gap-3 text-xs text-green-600 font-medium">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>Envío gratis</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>Garantía</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white rounded-xl shadow-md p-12 text-center">
                            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">No hay productos disponibles</h3>
                            <p class="text-gray-500">Pronto agregaremos nuevos productos. ¡Vuelve pronto!</p>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <!-- Paginación -->
            @if($products->hasPages())
                <div class="mt-8">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        {{ $products->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Sección de Confianza -->
    <div class="bg-white py-12 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-center text-gray-900 mb-8">¿Por qué comprar con nosotros?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Envío Gratis</h3>
                    <p class="text-sm text-gray-600">En todos tus pedidos, sin mínimo de compra</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Pago Contraentrega</h3>
                    <p class="text-sm text-gray-600">Paga cuando recibas tu producto en Ipiales</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Garantía 30 Días</h3>
                    <p class="text-sm text-gray-600">Devoluciones gratis si no estás satisfecho</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Atención 24/7</h3>
                    <p class="text-sm text-gray-600">Soporte por WhatsApp siempre disponible</p>
                </div>
            </div>
        </div>
    </div>
    
</x-app-layout>