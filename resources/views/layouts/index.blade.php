<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <x-layouts.app>
    <h2 class="text-2xl font-semibold mb-4">Lista de asesores</h2>
</x-layouts.app>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <div class="flex justify-between mb-4">
                    <form method="GET" action="{{ route('contacts.index') }}">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar..." class="border rounded px-2 py-1">
                        <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded">Buscar</button>
                    </form>
                    <a href="{{ route('contacts.create') }}" class="bg-green-500 text-white px-3 py-1 rounded">Nuevo contacto</a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Nombre</th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            <tr>
                                <td class="border p-2">{{ $contact->id }}</td>
                                <td class="border p-2">{{ $contact->name }}</td>
                                <td class="border p-2">{{ $contact->email }}</td>
                                <td class="border p-2">{{ $contact->phone }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $contacts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

</html>