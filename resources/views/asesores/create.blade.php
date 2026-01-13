@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-8">
        <h1 class="text-3xl font-extrabold text-blue-700 mb-6 text-center">
            {{ isset($asesor) ? 'Editar asesor' : 'Registrar nuevo asesor' }}
        </h1>

        <form id="asesorForm"
            action="{{ isset($asesor) ? route('asesores.update', $asesor->id) : route('asesores.store') }}" method="POST"
            class="space-y-5">

            @csrf
            @if(isset($asesor))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $asesor->name ?? '') }}"
                        class="mt-1 border-gray-300 rounded-lg w-full" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Edad</label>
                    <input type="number" name="edad" value="{{ old('edad', $asesor->edad ?? '') }}"
                        class="mt-1 border-gray-300 rounded-lg w-full" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Apellido paterno</label>
                    <input type="text" name="apepat" value="{{ old('apepat', $asesor->apepat ?? '') }}"
                        class="mt-1 border-gray-300 rounded-lg w-full" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Apellido materno</label>
                    <input type="text" name="apemat" value="{{ old('apemat', $asesor->apemat ?? '') }}"
                        class="mt-1 border-gray-300 rounded-lg w-full" required>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700">Correo electrónico</label>
                    <input type="email" name="email" value="{{ old('email', $asesor->email ?? '') }}"
                        class="mt-1 border-gray-300 rounded-lg w-full" required>
                </div>
                <select name="role_id" class="mt-1 border-gray-300 rounded-lg w-full" required>
                    <option value="">Seleccione tipo de asesor</option>

                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $asesor->role_id ?? '') == $role->id ? 'selected' : '' }}>
                            {{ $role->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button" id="btnCancelar" class="bg-red-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                    Cancelar
                </button>

                <button type="button" id="btnLimpiar"
                    class="bg-gray-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg">
                    Limpiar
                </button>

                <button type="submit" class="bg-green-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
                    {{ isset($asesor) ? 'Actualizar' : 'Guardar' }}
                </button>
            </div>
        </form>
    </div>

    {{-- SweetAlert --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const form = document.getElementById('asesorForm');

            document.getElementById('btnLimpiar').onclick = () => {
                Swal.fire({
                    title: '¿Limpiar formulario?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, limpiar',
                }).then(r => r.isConfirmed && form.reset());
            };

            document.getElementById('btnCancelar').onclick = () => {
                Swal.fire({
                    title: '¿Cancelar?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Salir',
                }).then(r => r.isConfirmed && window.location.href = "{{ route('asesores.index') }}");
            };

            form.addEventListener('submit', e => {
                e.preventDefault();
                Swal.fire({
                    title: "{{ isset($asesor) ? '¿Actualizar asesor?' : '¿Guardar asesor?' }}",
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Confirmar',
                }).then(r => r.isConfirmed && form.submit());
            });
        });
    </script>
@endsection