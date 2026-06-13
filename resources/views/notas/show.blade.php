<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $nota->titulo }}
            </h2>

            <div class="flex items-center gap-2">
                @can('editar-notas')
                    <a href="{{ route('notas.edit', $nota) }}">
                        <x-secondary-button>Editar</x-secondary-button>
                    </a>
                @endcan

                @can('eliminar-notas')
                    <form action="{{ route('notas.destroy', $nota) }}" method="POST" onsubmit="return confirm('Eliminar esta nota?')">
                        @csrf
                        @method('DELETE')
                        <x-danger-button type="submit">Eliminar</x-danger-button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                <p class="text-sm text-gray-500">
                    Creada el {{ $nota->created_at->format('d/m/Y H:i') }}
                    @if ($nota->updated_at->ne($nota->created_at))
                        - Editada el {{ $nota->updated_at->format('d/m/Y H:i') }}
                    @endif
                </p>

                @can('ver-todas-las-notas')
                    <p class="text-sm text-gray-500">
                        Autor: {{ $nota->user->name }}
                    </p>
                @endcan

                <div class="whitespace-pre-wrap text-gray-800">{{ $nota->contenido }}</div>

                <div class="pt-4">
                    <a href="{{ route('notas.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                        Volver a la lista
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
