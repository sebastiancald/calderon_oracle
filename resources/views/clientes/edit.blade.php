@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-3xl font-semibold text-gray-900">Editar Cliente</h1>
        </div>
    </div>

    <div class="mt-8">
        <form action="{{ route('clientes.update', $cliente) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="bg-white shadow-lg rounded-lg px-6 py-8">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-2">Información del Cliente</h3>
                    <p class="text-sm text-gray-500">Modifique los datos del cliente. Los campos marcados con * son obligatorios.</p>
                </div>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="cedula" class="block text-sm font-medium text-gray-700 mb-2">Cédula *</label>
                            <input type="text" name="cedula" id="cedula" value="{{ old('cedula', $cliente->cedula) }}" required
                                class="form-input w-full">
                            @error('cedula')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="correo" class="block text-sm font-medium text-gray-700 mb-2">Correo Electrónico *</label>
                            <input type="email" name="correo" id="correo" value="{{ old('correo', $cliente->correo) }}" required
                                class="form-input w-full">
                            @error('correo')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="nombres" class="block text-sm font-medium text-gray-700 mb-2">Nombres Completos *</label>
                            <input type="text" name="nombres" id="nombres" value="{{ old('nombres', $cliente->nombres) }}" required
                                class="form-input w-full">
                            @error('nombres')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="direccion" class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                            <textarea name="direccion" id="direccion" rows="3"
                                class="form-input w-full">{{ old('direccion', $cliente->direccion) }}</textarea>
                            @error('direccion')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="telefono" class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" value="{{ old('telefono', $cliente->telefono) }}"
                                class="form-input w-full">
                            @error('telefono')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    Actualizar Cliente
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

