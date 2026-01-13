@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow mt-6">
        <h1 class="text-2xl font-bold mb-4">Listado de Asesores</h1>
        <script src="https://cdn.jsdelivr.net/npm/heroicons@2.0.13/outline/index.min.js"></script>

        {{-- Barra de búsqueda --}}
        <form method="GET" action="{{ route('asesores.index') }}" class="mb-4">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre o correo..."
                class="border border-gray-300 rounded-lg px-4 py-2 w-1/2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Buscar
            </button>
            <a href="{{ route('asesores.create') }}" class="ml-2 text-blue-600 hover:underline">+ Nuevo asesor</a>
        </form>

        {{-- Tabla --}}
        <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2 border-b">Nombre</th>
                    <th class="px-4 py-2 border-b">Email</th>
                    <th class="px-4 py-2 border-b">Edad</th>
                    <th class="px-4 py-2 border-b">Rol</th>
                    <th class="px-4 py-2 border-b">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($asesores as $asesor)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $asesor->name }}</td>
                        <td class="px-4 py-2">{{ $asesor->email }}</td>
                        <td class="px-4 py-2">{{ $asesor->edad }}</td>
                        <td class="px-4 py-2">
                            @if($asesor->role)
                                        <span class="px-2 py-1 rounded text-sm
                                {{ $asesor->role->nombre === 'Digital'
                                ? 'bg-blue-100 text-blue-800'
                                : 'bg-green-100 text-green-800' }}">
                                            {{ $asesor->role->nombre }}
                                        </span>
                            @else
                                <span class="px-2 py-1 rounded text-sm bg-gray-100 text-gray-600">
                                    Sin asignar
                                </span>
                            @endif
                        </td>

                        {{-- <td>
                            {{ $asesor->role->nombre ?? 'Sin asignar' }}
                        </td>
                        --- }}

                        <td class="px-4 py-2">
                            {{-- <a href="#" class="text-blue-500 hover:underline">Editar</a>
                            <a href="#" class="text-red-500 hover:underline ml-2">Eliminar</a>
                            --}}

                            <div class="flex items-center space-x-2">

                                {{-- Editar --}}
                                <a href="{{ route('asesores.edit', $asesor->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition duration-150 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5h2m-1-1v2m-7 7l3 3 8-8-3-3-8 8zm10.586-5.414L16 7l-3 3" />
                                    </svg>
                                </a>

                                {{-- Eliminar --}}
                                <form action="{{ route('asesores.destroy', $asesor->id) }}" method="POST"
                                    onsubmit="return confirm('¿Seguro que deseas eliminar este asesor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition duration-150 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>

                            </div>


                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center text-gray-500">
                            No se encontraron asesores.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Paginación --}}
        <div class="mt-4">
            {{ $asesores->links() }}
        </div>
    </div>
@endsection