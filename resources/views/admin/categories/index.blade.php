{{-- resources/views/admin/categories/index.blade.php --}}
<x-app-layout>
    <x-slot name="title">Categorías</x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Categorías</h1>
        <a href="{{ route('admin.categories.create') }}"
           class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
            + Nueva Categoría
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-600 text-white rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <table class="w-full text-left">
            <thead class="border-b border-gray-200 dark:border-gray-700">
                <tr>
                    <th class="py-3">Nombre</th>
                    <th class="py-3">Slug</th>
                    <th class="py-3">Estado</th>
                    <th class="py-3 w-32">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-3">{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>
                            <span class="px-3 py-1 rounded text-sm
                                {{ $category->is_active ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">
                                {{ $category->is_active ? 'Activa' : 'Inactiva' }}
                            </span>
                        </td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="text-blue-500 hover:text-blue-700">Editar</a>

                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar categoría?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-5">
            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>
