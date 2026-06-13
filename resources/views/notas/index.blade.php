<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Notas
            </h2>

            @can('crear-notas')
                <a href="{{ route('notas.create') }}">
                    <x-primary-button>Nueva Nota</x-primary-button>
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($notas->isEmpty())
                <div class="bg-white shadow sm:rounded-lg p-6 text-center text-gray-500">
                    No hay notas registradas.
                </div>
            @else
                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Titulo</th>
                                @can('ver-todas-las-notas')
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Autor</th>
                                @endcan
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Fecha</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($notas as $nota)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $nota->titulo }}
                                    </td>
                                    @can('ver-todas-las-notas')
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $nota->user->name }}
                                        </td>
                                    @endcan
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $nota->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('notas.show', $nota) }}" class="text-indigo-600 hover:text-indigo-900">Ver</a>

                                            @can('editar-notas')
                                                <a href="{{ route('notas.edit', $nota) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                            @endcan

                                            @can('eliminar-notas')
                                                <form action="{{ route('notas.destroy', $nota) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar esta nota?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
