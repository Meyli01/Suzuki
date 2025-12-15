@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-8">
    <h1 class="text-3xl font-extrabold text-blue-700 mb-6 text-center">Registrar nuevo asesor</h1>

    <form id="asesorForm" action="{{ route('asesores.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700">Nombre</label>
                <input type="text" name="name" id="name" class="mt-1 border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full" required>
            </div>

            <div>
                <label for="edad" class="block text-sm font-semibold text-gray-700">Edad</label>
                <input type="number" name="edad" id="edad" class="mt-1 border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full" required>
            </div>

            <div>
                <label for="apepat" class="block text-sm font-semibold text-gray-700">Apellido paterno</label>
                <input type="text" name="apepat" id="apepat" class="mt-1 border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full" required>
            </div>

            <div>
                <label for="apemat" class="block text-sm font-semibold text-gray-700">Apellido materno</label>
                <input type="text" name="apemat" id="apemat" class="mt-1 border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full" required>
            </div>

            <div class="sm:col-span-2">
                <label for="email" class="block text-sm font-semibold text-gray-700">Correo electrónico</label>
                <input type="email" name="email" id="email" class="mt-1 border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg w-full" required>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            {{-- Botón Cancelar --}}
            <button type="button" id="btnCancelar"
                class="bg-red-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg transition duration-150">
                Cancelar
            </button>

            {{-- Botón Limpiar --}}
            <button type="button" id="btnLimpiar"
                class="bg-gray-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg transition duration-150">
                Limpiar
            </button>

            {{-- Botón Guardar --}}
            <button type="submit" id="btnGuardar"
                class="bg-green-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition duration-150">
                Guardar
            </button>
        </div>
    </form>
</div>

{{-- Script con las alertas --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById('asesorForm');

    // 🔹 Botón LIMPIAR
    document.getElementById('btnLimpiar').addEventListener('click', () => {
        Swal.fire({
            title: '¿Limpiar formulario?',
            text: "Se borrarán todos los campos.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, limpiar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#e40c0cff',
        }).then((result) => {
            if (result.isConfirmed) {
                form.reset();
                Swal.fire('Limpio', 'El formulario ha sido limpiado.', 'success');
            }
        });
    });

    // 🔹 Botón CANCELAR
    document.getElementById('btnCancelar').addEventListener('click', () => {
        Swal.fire({
            title: '¿Cancelar registro?',
            text: "Perderás los datos ingresados.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, salir',
            cancelButtonText: 'Seguir aquí',
            confirmButtonColor: '#e40c0cff',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('asesores.index') }}";
            }
        });
    });

    // 🔹 Botón GUARDAR (confirmación antes de enviar)
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        Swal.fire({
            title: '¿Guardar asesor?',
            text: "Se registrará un nuevo asesor en la base de datos.",
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#25eb8fff',
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endsection
