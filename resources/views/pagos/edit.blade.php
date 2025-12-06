@extends('layouts.app')

@section('title', 'Editar Pago')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-3xl font-semibold text-gray-900">Editar Pago</h1>
        </div>
    </div>

    <div class="mt-8">
        <form action="{{ route('pagos.update', $pago) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="bg-white shadow-lg rounded-lg px-6 py-8">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-2">Información del Pago</h3>
                    <p class="text-sm text-gray-500">Modifique los datos del pago. Los campos marcados con * son obligatorios.</p>
                </div>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="cedula" class="block text-sm font-medium text-gray-700 mb-2">Cliente *</label>
                            <select name="cedula" id="cedula" required class="form-input w-full">
                                <option value="">Seleccione un cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->cedula }}" {{ old('cedula', $pago->cedula) == $cliente->cedula ? 'selected' : '' }}>
                                        {{ $cliente->cedula }} - {{ $cliente->nombres }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cedula')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pago_mensual" class="block text-sm font-medium text-gray-700 mb-2">Pago Mensual (Cuota) *</label>
                            <input type="number" name="pago_mensual" id="pago_mensual" value="{{ old('pago_mensual', $pago->pago_mensual) }}" step="0.01" min="0" required
                                class="form-input w-full">
                            @error('pago_mensual')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="fecha_pago" class="block text-sm font-medium text-gray-700 mb-2">Fecha de Pago *</label>
                            <input type="date" name="fecha_pago" id="fecha_pago" value="{{ old('fecha_pago', $pago->fecha_pago->format('Y-m-d')) }}" required
                                class="form-input w-full">
                            @error('fecha_pago')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded">
                        <p class="text-sm text-blue-700">
                            <strong>Nota:</strong> La dirección IP se actualizará automáticamente al guardar.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    Actualizar Pago
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

