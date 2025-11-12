{{-- resources/views/admin/categories/create.blade.php --}}
<x-app-layout>
    <x-slot name="title">Crear Categoría</x-slot>

    <h1 class="text-2xl font-bold mb-6">Crear Categoría</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST"
          class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 space-y-5">
        @csrf

        <div>
            <label class="font-semibold">Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full p-2 rounded-lg border dark:bg-gray-700">
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="font-semibold">Estado</label>
            <select name="is_active" class="w-full p-2 rounded-lg border dark:bg-gray-700">
                <option value="1" selected>Activa</option>
                <option value="0">Inactiva</option>
            </select>
        </div>

        <button class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
            Guardar
        </button>
    </form>
</x-app-layout>
