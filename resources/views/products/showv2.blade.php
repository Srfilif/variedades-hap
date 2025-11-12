{{-- resources/views/products/show.blade.php --}}
<x-app-layout>
    <x-slot name="title">{{ $product->name }}</x-slot>
    
    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-3">
        <div class="container mx-auto px-4">
            <nav class="flex text-sm text-gray-600">
                <a href="{{ route('products.index') }}" class="hover:text-purple-600">Inicio</a>
                <span class="mx-2">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-purple-600">Productos</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800 font-medium">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <!-- Badges de Confianza -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 py-3">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center gap-6 text-white text-sm font-medium">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Envío GRATIS</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Contraentrega GRATIS en Ipiales</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Garantía de Calidad</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Devoluciones Gratis</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Product Detail -->
    <section class="py-8">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-xl shadow-xl overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    
                    <!-- Galería de Imágenes -->
                    <div class="p-6 bg-gray-50">
                        @if($product->images->count() > 0)
                            <div class="sticky top-20">
                                <div class="mb-4 rounded-lg overflow-hidden shadow-md">
                                    <img id="mainImage" 
                                         src="{{ $product->images->first()->url }}" 
                                         alt="{{ $product->name }}"
                                         class="w-full h-80 object-cover">
                                </div>
                                
                                @if($product->images->count() > 1)
                                    <div class="grid grid-cols-4 gap-2">
                                        @foreach($product->images as $image)
                                            <img src="{{ $image->url }}" 
                                                 alt="{{ $product->name }}"
                                                 onclick="changeMainImage('{{ $image->url }}')"
                                                 class="w-full h-20 object-cover rounded-md cursor-pointer border-2 border-transparent hover:border-purple-500 transition">
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="w-full h-80 bg-gradient-to-br from-purple-200 to-purple-400 rounded-lg flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="mx-auto h-24 w-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="mt-3 text-white font-bold">Sin imagen disponible</p>
                                </div>
                            </div>
                        @endif

                        <!-- Garantías debajo de imágenes -->
                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 text-center">
                                <svg class="w-8 h-8 mx-auto text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <p class="text-xs font-semibold text-gray-700">Compra Segura</p>
                            </div>
                            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 text-center">
                                <svg class="w-8 h-8 mx-auto text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-xs font-semibold text-gray-700">Entrega Rápida</p>
                            </div>
                            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 text-center">
                                <svg class="w-8 h-8 mx-auto text-purple-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                <p class="text-xs font-semibold text-gray-700">Pago Flexible</p>
                            </div>
                            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 text-center">
                                <svg class="w-8 h-8 mx-auto text-orange-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <p class="text-xs font-semibold text-gray-700">Soporte 24/7</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información del Producto -->
                    <div class="p-6 lg:p-8">
                        <!-- Header -->
                        <div class="mb-5">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-1 bg-purple-100 text-purple-600 text-xs font-semibold rounded-full">
                                    SKU: {{ $product->sku }}
                                </span>
                                
                                @if($product->stock > 0)
                                    <span class="px-2 py-1 bg-green-100 text-green-600 text-xs font-semibold rounded-full">
                                        ✓ {{ $product->stock }} Disponibles
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-600 text-xs font-semibold rounded-full">
                                        ✗ Agotado
                                    </span>
                                @endif
                            </div>
                            
                            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-3">{{ $product->name }}</h1>
                            
                            <!-- Precio -->
                            <div class="bg-gradient-to-r from-purple-50 to-purple-100 border-2 border-purple-200 rounded-xl p-4 mb-4">
                                <p class="text-xs text-purple-600 font-semibold mb-1">Precio Total:</p>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-4xl font-bold text-purple-600" id="displayPrice">
                                        ${{ number_format($product->base_price, 2) }}
                                    </span>
                                    <span class="text-gray-500 text-lg font-medium">MXN</span>
                                </div>
                                <p class="text-xs text-purple-500 mt-1" id="priceNote">
                                    @if($product->hasVariations())
                                        * El precio se ajusta según las opciones seleccionadas
                                    @else
                                        Precio fijo
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <!-- Descripción -->
                        @if($product->description)
                            <div class="mb-6 pb-6 border-b border-gray-200">
                                <h3 class="text-base font-bold text-gray-900 mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Descripción del Producto
                                </h3>
                                <p class="text-sm text-gray-700 leading-relaxed">{{ $product->description }}</p>
                            </div>
                        @endif

                        <!-- Detalles del Producto con "Ver más" -->
                        @if($product->details)
                            <div class="mb-6 pb-6 border-b border-gray-200">
                                <h3 class="text-base font-bold text-gray-900 mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Detalles del Producto
                                </h3>
                                <div id="productDetails">
                                    <div id="detailsPreview" class="text-sm text-gray-700 leading-relaxed">
                                        {{ Str::limit($product->details, 150) }}
                                    </div>
                                    <div id="detailsFull" class="text-sm text-gray-700 leading-relaxed hidden">
                                        {{ $product->details }}
                                    </div>
                                    @if(strlen($product->details) > 150)
                                        <button onclick="toggleDetails()" id="toggleDetailsBtn" class="mt-2 text-purple-600 hover:text-purple-700 font-semibold text-sm flex items-center gap-1">
                                            <span id="toggleText">Ver más</span>
                                            <svg id="toggleIcon" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        <!-- Formulario de Cotización -->
                        <form id="quoteForm" action="{{ route('quote.whatsapp') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <!-- Variaciones -->
                            @if($product->variations->count() > 0)
                                <div class="mb-5">
                                    <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                        </svg>
                                        Personaliza tu Producto
                                    </h3>
                                    
                                    <div class="space-y-4">
                                        @foreach($product->variations as $variation)
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                    {{ $variation->name }} <span class="text-red-500">*</span>
                                                </label>
                                                <select name="variations[]" 
                                                        class="variation-select w-full px-3 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition text-sm"
                                                        required>
                                                    <option value="">-- Selecciona {{ $variation->name }} --</option>
                                                    @foreach($variation->values as $value)
                                                        <option value="{{ $value->id }}" 
                                                                data-adjustment="{{ $value->price_adjustment }}">
                                                            {{ $value->value }}
                                                            @if($value->price_adjustment != 0)
                                                                ({{ $value->price_adjustment >= 0 ? '+' : '' }}${{ number_format(abs($value->price_adjustment), 2) }})
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Cantidad -->
                            <div class="mb-5">
                                <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                    </svg>
                                    Cantidad <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-center gap-3">
                                    <button type="button" 
                                            onclick="decrementQuantity()"
                                            class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white rounded-lg font-bold text-xl shadow-md transition">
                                        −
                                    </button>
                                    <input type="number" 
                                           name="quantity" 
                                           id="quantity"
                                           value="1" 
                                           min="1" 
                                           max="{{ $product->stock > 0 ? $product->stock : 100 }}"
                                           class="w-24 text-center text-lg font-bold px-3 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                           required>
                                    <button type="button" 
                                            onclick="incrementQuantity()"
                                            class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white rounded-lg font-bold text-xl shadow-md transition">
                                        +
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Botón de WhatsApp -->
                            <div class="space-y-3">
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-3">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                    <span class="text-lg">Cotizar por WhatsApp</span>
                                </button>
                                
                                <p class="text-center text-xs text-gray-500 flex items-center justify-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Serás redirigido a WhatsApp con tu cotización lista
                                </p>
                            </div>
                        </form>

                        <!-- Información Adicional -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Producto verificado</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <span>Pago seguro</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                    <span>Varios métodos de pago</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>Devolución fácil</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    @push('scripts')
    <script>
        const basePrice = {{ $product->base_price }};
        const displayPrice = document.getElementById('displayPrice');
        const variationSelects = document.querySelectorAll('.variation-select');
        const quantityInput = document.getElementById('quantity');
        const maxStock = {{ $product->stock > 0 ? $product->stock : 100 }};
        
        function changeMainImage(url) {
            const mainImage = document.getElementById('mainImage');
            mainImage.style.opacity = '0';
            setTimeout(() => {
                mainImage.src = url;
                mainImage.style.opacity = '1';
            }, 150);
        }

        function toggleDetails() {
            const preview = document.getElementById('detailsPreview');
            const full = document.getElementById('detailsFull');
            const toggleText = document.getElementById('toggleText');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (preview.classList.contains('hidden')) {
                preview.classList.remove('hidden');
                full.classList.add('hidden');
                toggleText.textContent = 'Ver más';
                toggleIcon.style.transform = 'rotate(0deg)';
            } else {
                preview.classList.add('hidden');
                full.classList.remove('hidden');
                toggleText.textContent = 'Ver menos';
                toggleIcon.style.transform = 'rotate(180deg)';
            }
        }
        
        function updatePrice() {
            let finalPrice = basePrice;
            
            variationSelects.forEach(select => {
                const selectedOption = select.options[select.selectedIndex];
                if (selectedOption && selectedOption.value) {
                    const adjustment = parseFloat(selectedOption.dataset.adjustment) || 0;
                    finalPrice += adjustment;
                }
            });
            
            const quantity = parseInt(quantityInput.value) || 1;
            const totalPrice = finalPrice * quantity;
            
            displayPrice.style.transform = 'scale(0.95)';
            setTimeout(() => {
                displayPrice.textContent = ' + totalPrice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                displayPrice.style.transform = 'scale(1)';
            }, 100);
        }
        
        function incrementQuantity() {
            const current = parseInt(quantityInput.value) || 1;
            if (current < maxStock) {
                quantityInput.value = current + 1;
                updatePrice();
            }
        }
        
        function decrementQuantity() {
            const current = parseInt(quantityInput.value) || 1;
            if (current > 1) {
                quantityInput.value = current - 1;
                updatePrice();
            }
        }
        
        variationSelects.forEach(select => {
            select.addEventListener('change', updatePrice);
        });
        
        quantityInput.addEventListener('input', updatePrice);
        
        document.getElementById('quoteForm').addEventListener('submit', function(e) {
            const allVariationsSelected = Array.from(variationSelects).every(select => select.value !== '');
            
            if (!allVariationsSelected && variationSelects.length > 0) {
                e.preventDefault();
                alert('⚠️ Por favor selecciona todas las opciones antes de continuar.');
                return false;
            }
            
            const quantity = parseInt(quantityInput.value);
            if (quantity < 1 || quantity > maxStock) {
                e.preventDefault();
                alert(`⚠️ La cantidad debe estar entre 1 y ${maxStock}.`);
                return false;
            }
        });
        
        // Smooth transitions
        displayPrice.style.transition = 'all 0.2s ease';
    </script>
    @endpush
</x-app-layout>