{{-- resources/views/admin/products/edit.blade.php --}}
@extends('layouts.admin')

@section('page-title', 'Editar Producto')

@section('content')
<div class="py-12 bg-gray-100 dark:bg-gray-900 transition-colors duration-300 min-h-screen">
    <div class="max-w-7xl mx-auto p-6 sm:p-10">
        {{-- Breadcrumb Navigation --}}
        <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 mb-6">
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition duration-200">
                <i class="fas fa-home mr-1"></i>Inicio
            </a>
            <i class="fas fa-chevron-right text-xs"></i>
            <a href="{{ route('admin.products.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition duration-200">
                Productos
            </a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-gray-900 dark:text-white font-medium">Editar Producto</span>
        </nav>

        {{-- Header --}}
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                <div class="flex items-center mb-4 sm:mb-0">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full mr-4">
                        <i class="fas fa-edit text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Editar Producto</h1>
                        <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">Modifica la información del producto: <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $product->name }}</span></p>
                    </div>
                </div>

                {{-- Theme Toggle Button --}}
                <button onclick="toggleTheme()"
                    class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out">
                    <i class="fas fa-sun dark:hidden"></i>
                    <i class="fas fa-moon hidden dark:block"></i>
                </button>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
            <div class="p-6 sm:p-8">
                <form action="{{ route('admin.products.update', $product) }}" 
                      method="POST" 
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    {{-- Información básica --}}
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="p-2 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg mr-3">
                                <i class="fas fa-info-circle text-lg"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                Información Básica
                            </h3>
                        </div>
                        
                         <div class="grid grid-cols-1 gap-6">

                {{-- Nombre --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-tag mr-1 text-indigo-600 dark:text-indigo-400"></i>
                        Nombre del Producto <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                               focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                               bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200"
                        required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Categoría --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-layer-group mr-1 text-indigo-600 dark:text-indigo-400"></i>
                        Categoría <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                               focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                               bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200">

                        <option value="">Sin categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <p class="text-red-500 text-xs mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Descripción --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-align-left mr-1 text-indigo-600 dark:text-indigo-400"></i>
                        Descripción
                    </label>
                    <textarea name="description" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                               focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                               bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Fila SKU / Precios / Stock --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                    {{-- SKU --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-barcode mr-1 text-purple-600 dark:text-purple-400"></i>
                            SKU <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                                   focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                   bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200"
                            required>
                    </div>

                    {{-- Precio base --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            <i class="fas fa-dollar-sign mr-1 text-indigo-600"></i> Precio Base <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="0.01" min="0"
                            name="base_price" value="{{ old('base_price', $product->base_price) }}"
                            class="w-full px-4 py-3 border dark:border-gray-600 rounded-lg dark:bg-gray-700"
                            required>
                    </div>

                    {{-- Precio descuento --}}
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            <i class="fas fa-tags mr-1 text-indigo-600"></i> Precio con Descuento
                        </label>
                        <input type="number" step="0.01" min="0"
                            name="discount_price" value="{{ old('discount_price', $product->discount_price) }}"
                            class="w-full px-4 py-3 border dark:border-gray-600 rounded-lg dark:bg-gray-700">
                    </div>

                    {{-- Stock --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-boxes mr-1 text-blue-600 dark:text-blue-400"></i>
                            Stock <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0"
                            name="stock" value="{{ old('stock', $product->stock) }}"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg
                                   focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                                   bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200">
                    </div>

                </div>

                {{-- Detalles HTML (TinyMCE) --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        <i class="fas fa-pen-fancy mr-1 text-indigo-600"></i> Detalles del Producto (HTML)
                    </label>
                    <textarea id="editor" name="product_details">{{ old('product_details', $product->product_details) }}</textarea>
                </div>

                {{-- Checkboxes --}}
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="on_sale" value="1" {{ $product->on_sale ? 'checked' : '' }}>
                        En descuento
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="featured" value="1" {{ $product->featured ? 'checked' : '' }}>
                        Destacado
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                        Activo
                    </label>
                </div>
            </div>
        </div>
                        </div>
                    </div>
                    
                    {{-- Divider --}}
                    <div class="border-t border-gray-200 dark:border-gray-700 my-8"></div>
                    
                    {{-- Imágenes --}}
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="p-2 bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-lg mr-3">
                                <i class="fas fa-images text-lg"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                Gestión de Imágenes
                            </h3>
                        </div>
                        
                        {{-- Imágenes actuales --}}
                        @if($product->images->count() > 0)
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                <i class="fas fa-image mr-1 text-purple-600 dark:text-purple-400"></i>
                                Imágenes actuales
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                @foreach ($product->images as $image)
                                    <div class="relative group">
                                        <div class="relative overflow-hidden rounded-lg border-2 border-gray-300 dark:border-gray-600 transition-all duration-300 group-hover:border-red-500 dark:group-hover:border-red-400 group-hover:shadow-lg">
                                            <img src="{{ asset('storage/' . $image->path) }}" 
                                                 class="w-full h-32 object-cover"
                                                 alt="Imagen del producto">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-2">
                                                <label class="flex items-center cursor-pointer text-white text-xs font-semibold">
                                                    <input type="checkbox" 
                                                           name="delete_images[]" 
                                                           value="{{ $image->id }}"
                                                           class="w-4 h-4 text-red-600 bg-white border-gray-300 rounded focus:ring-red-500 mr-2">
                                                    <i class="fas fa-trash-alt mr-1"></i>
                                                    Eliminar
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-3 flex items-center">
                                <i class="fas fa-info-circle mr-1"></i>
                                Marca las imágenes que deseas eliminar
                            </p>
                        </div>
                        @else
                        <div class="mb-6 text-center py-8 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-dashed border-gray-300 dark:border-gray-600">
                            <i class="fas fa-image text-4xl text-gray-400 dark:text-gray-500 mb-2"></i>
                            <p class="text-sm text-gray-500 dark:text-gray-400">No hay imágenes disponibles</p>
                        </div>
                        @endif
                        
                        {{-- Subir nuevas imágenes --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                <i class="fas fa-cloud-upload-alt mr-1 text-purple-600 dark:text-purple-400"></i>
                                Subir nuevas imágenes
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl cursor-pointer bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 hover:from-gray-100 hover:to-gray-200 dark:hover:from-gray-600 dark:hover:to-gray-700 transition-all duration-300 transform hover:scale-[1.01]">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <i class="fas fa-cloud-upload-alt text-4xl mb-3 text-gray-400 dark:text-gray-500"></i>
                                        <p class="mb-2 text-sm text-gray-700 dark:text-gray-300">
                                            <span class="font-semibold">Click para subir</span> o arrastra y suelta
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-file-image mr-1"></i>
                                            PNG, JPG, WEBP (máx. 5MB cada una)
                                        </p>
                                    </div>
                                    <input type="file" 
                                           name="images[]" 
                                           multiple 
                                           accept="image/*"
                                           class="hidden"
                                           onchange="previewImages(event)">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 flex items-center">
                                <i class="fas fa-info-circle mr-1"></i>
                                Las nuevas imágenes se agregarán a las existentes
                            </p>
                            
                            <div id="image-preview" class="mt-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4"></div>
                        </div>
                    </div>
                    
                    {{-- Divider --}}
                    <div class="border-t border-gray-200 dark:border-gray-700 my-8"></div>
                    
                    {{-- Variaciones --}}
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="p-2 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-lg mr-3">
                                <i class="fas fa-sliders-h text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                    Variaciones del Producto
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                    <i class="fas fa-palette mr-1"></i>
                                    Gestiona las variaciones existentes o agrega nuevas
                                </p>
                            </div>
                        </div>
                        
                        <div id="variations-container" class="space-y-4 mb-6">
                            @foreach ($product->variations as $varIndex => $variation)
                                <div class="border-2 border-gray-300 dark:border-gray-600 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl variation-block shadow-md hover:shadow-lg transition-all duration-300" data-index="{{ $varIndex }}">
                                    <div class="flex justify-between items-center mb-5">
                                        <h4 class="font-bold text-lg text-gray-900 dark:text-white flex items-center">
                                            <div class="p-2 bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 rounded-lg mr-3">
                                                <i class="fas fa-palette"></i>
                                            </div>
                                            Variación #{{ $varIndex + 1 }}
                                        </h4>
                                        <label class="bg-red-100 hover:bg-red-200 dark:bg-red-900 dark:hover:bg-red-800 text-red-600 dark:text-red-400 px-4 py-2 rounded-lg font-semibold text-sm flex items-center transition duration-300 cursor-pointer">
                                            <input type="checkbox" 
                                                   name="delete_variations[]" 
                                                   value="{{ $variation->id }}"
                                                   class="w-4 h-4 text-red-600 bg-white border-gray-300 rounded focus:ring-red-500 mr-2">
                                            <i class="fas fa-trash-alt mr-1"></i>
                                            Eliminar
                                        </label>
                                    </div>
                                    
                                    <div class="mb-5">
                                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                            <i class="fas fa-tag mr-1 text-indigo-600 dark:text-indigo-400"></i>
                                            Nombre de la variación <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" 
                                               name="variations[{{ $varIndex }}][name]" 
                                               value="{{ $variation->name }}"
                                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200"
                                               placeholder="Ej: Color, Talla, Tamaño"
                                               required>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                            <i class="fas fa-list mr-1 text-indigo-600 dark:text-indigo-400"></i>
                                            Valores
                                        </label>
                                        <div class="values-container-{{ $varIndex }} space-y-3">
                                            @foreach ($variation->values as $valueIndex => $val)
                                                <div class="flex gap-3 items-start">
                                                    <div class="flex-1">
                                                        <input type="text" 
                                                               name="variations[{{ $varIndex }}][values][{{ $valueIndex }}][value]" 
                                                               value="{{ $val->value }}"
                                                               placeholder="Valor (ej: Rojo, XL)"
                                                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200" 
                                                               required>
                                                    </div>
                                                    <div class="w-40">
                                                        <div class="relative">
                                                            <span class="absolute left-3 top-3.5 text-gray-500 dark:text-gray-400 font-semibold">$</span>
                                                            <input type="number" 
                                                                   name="variations[{{ $varIndex }}][values][{{ $valueIndex }}][price_adjustment]" 
                                                                   value="{{ $val->price_adjustment }}"
                                                                   placeholder="Ajuste"
                                                                   step="0.01"
                                                                   class="w-full pl-7 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200" 
                                                                   required>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <button type="button" 
                                            onclick="addValue({{ $varIndex }})" 
                                            class="inline-flex items-center px-4 py-2 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 text-blue-700 dark:text-blue-300 rounded-lg font-semibold text-sm transition duration-300 transform hover:scale-105">
                                        <i class="fas fa-plus mr-2"></i>
                                        Agregar valor
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        
                        <button type="button" 
                                onclick="addVariation()" 
                                class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105">
                            <i class="fas fa-plus-circle mr-2 text-lg"></i>
                            Agregar Nueva Variación
                        </button>
                    </div>
                    
                    {{-- Botones de acción --}}
                    <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-8 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('admin.products.index') }}" 
                           class="w-full sm:w-auto px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 rounded-lg transition-colors duration-300 font-semibold text-center">
                            <i class="fas fa-times mr-2"></i>
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-700 dark:hover:bg-indigo-800 text-white rounded-lg transition duration-300 ease-in-out font-semibold shadow-md transform hover:scale-105">
                            <i class="fas fa-save mr-2 text-lg"></i>
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let variationIndex = {{ count($product->variations) }};
    
    // Preview de imágenes
    function previewImages(event) {
        const previewContainer = document.getElementById('image-preview');
        previewContainer.innerHTML = '';
        
        const files = event.target.files;
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `
                    <div class="relative overflow-hidden rounded-lg border-2 border-gray-300 dark:border-gray-600 transition-all duration-300 group-hover:border-indigo-500 dark:group-hover:border-indigo-400 group-hover:shadow-lg transform group-hover:scale-105">
                        <img src="${e.target.result}" 
                             class="w-full h-32 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-2">
                            <div class="text-white text-xs truncate w-full">
                                <i class="fas fa-image mr-1"></i>
                                ${file.name}
                            </div>
                        </div>
                    </div>
                `;
                previewContainer.appendChild(div);
            };
            
            reader.readAsDataURL(file);
        }
    }
    
    // Agregar variación
    function addVariation() {
        const container = document.getElementById('variations-container');
        const html = `
            <div class="border-2 border-gray-300 dark:border-gray-600 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl variation-block shadow-md hover:shadow-lg transition-all duration-300" data-index="${variationIndex}">
                <div class="flex justify-between items-center mb-5">
                    <h4 class="font-bold text-lg text-gray-900 dark:text-white flex items-center">
                        <div class="p-2 bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 rounded-lg mr-3">
                            <i class="fas fa-palette"></i>
                        </div>
                        Variación #${variationIndex + 1} <span class="ml-2 text-xs font-normal text-green-600 dark:text-green-400">(Nueva)</span>
                    </h4>
                    <button type="button" 
                            onclick="removeVariation(${variationIndex})" 
                            class="bg-red-100 hover:bg-red-200 dark:bg-red-900 dark:hover:bg-red-800 text-red-600 dark:text-red-400 px-4 py-2 rounded-lg font-semibold text-sm flex items-center transition duration-300 transform hover:scale-105">
                        <i class="fas fa-trash-alt mr-2"></i>
                        Eliminar
                    </button>
                </div>
                
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-tag mr-1 text-indigo-600 dark:text-indigo-400"></i>
                        Nombre de la variación <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="variations[${variationIndex}][name]" 
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200"
                           placeholder="Ej: Color, Talla, Tamaño"
                           required>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 flex items-center">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tipo de variación (ej: Color, Talla, Material)
                    </p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                        <i class="fas fa-list mr-1 text-indigo-600 dark:text-indigo-400"></i>
                        Valores
                    </label>
                    <div class="values-container-${variationIndex} space-y-3">
                        <div class="flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="text" 
                                       name="variations[${variationIndex}][values][0][value]" 
                                       placeholder="Valor (ej: Rojo, XL)"
                                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200" 
                                       required>
                            </div>
                            <div class="w-40">
                                <div class="relative">
                                    <span class="absolute left-3 top-3.5 text-gray-500 dark:text-gray-400 font-semibold">$</span>
                                    <input type="number" 
                                           name="variations[${variationIndex}][values][0][price_adjustment]" 
                                           placeholder="Ajuste"
                                           step="0.01"
                                           class="w-full pl-7 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200" 
                                           required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="button" 
                        onclick="addValue(${variationIndex})" 
                        class="inline-flex items-center px-4 py-2 bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 text-blue-700 dark:text-blue-300 rounded-lg font-semibold text-sm transition duration-300 transform hover:scale-105">
                    <i class="fas fa-plus mr-2"></i>
                    Agregar valor
                </button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        variationIndex++;
    }
    
    // Remover variación
    function removeVariation(index) {
        const element = document.querySelector(`[data-index="${index}"]`);
        element.style.opacity = '0';
        element.style.transform = 'scale(0.95)';
        element.style.transition = 'all 0.3s ease-in-out';
        setTimeout(() => element.remove(), 300);
    }
    
    // Agregar valor a variación
    function addValue(variationIndex) {
        const container = document.querySelector(`.values-container-${variationIndex}`);
        const valueCount = container.children.length;
        const html = `
            <div class="flex gap-3 items-start">
                <div class="flex-1">
                    <input type="text" 
                           name="variations[${variationIndex}][values][${valueCount}][value]" 
                           placeholder="Valor"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200" 
                           required>
                </div>
                <div class="w-40">
                    <div class="relative">
                        <span class="absolute left-3 top-3.5 text-gray-500 dark:text-gray-400 font-semibold">$</span>
                        <input type="number" 
                               name="variations[${variationIndex}][values][${valueCount}][price_adjustment]" 
                               placeholder="Ajuste"
                               step="0.01"
                               class="w-full pl-7 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition duration-200" 
                               required>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    // Theme Toggle Function
    function toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.classList.contains('dark') ? 'dark' : 'light';
        
        if (currentTheme === 'dark') {
            html.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            html.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        }
    }

    // Initialize theme on page load
    document.addEventListener('DOMContentLoaded', function() {
        const theme = localStorage.getItem('theme') || 'light';
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        }
    });
</script>
<script src="https://cdn.tiny.cloud/1/28dn8c7q0j1briid0en4suw7mde1sfnxmdqq7s553dhi79vt/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<script>
    tinymce.init({
        selector: '#editor',
        height: 350,
        plugins: 'link image code lists',
        toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | code',
        skin: document.documentElement.classList.contains('dark') ? 'oxide-dark' : 'oxide',
        content_css: document.documentElement.classList.contains('dark') ? 'dark' : 'default'
    });
</script>
@endpush