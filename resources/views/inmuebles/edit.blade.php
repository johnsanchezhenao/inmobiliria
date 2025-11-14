@extends('layouts.app')

@section('content')
<div style="display:flex; justify-content:center; align-items:center; min-height:90vh; background-color:#f4f6f8;">
    <div style="background-color:white; padding:30px 40px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.15); width:450px;">
        <h2 style="text-align:center; color:#28a745; margin-bottom:25px;">✏️ Editar Inmueble</h2>

        <form action="{{ route('inmuebles.update', $inmueble) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom:15px;">
                <label style="font-weight:bold;">Título:</label>
                <input type="text" name="titulo" value="{{ $inmueble->titulo }}" required 
                       style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
            </div>

            <div style="margin-bottom:15px;">
                <label style="font-weight:bold;">Descripción:</label>
                <textarea name="descripcion" required 
                          style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; resize:none; height:80px;">{{ $inmueble->descripcion }}</textarea>
            </div>

            <div style="margin-bottom:15px;">
                <label style="font-weight:bold;">Dirección:</label>
                <input type="text" name="direccion" value="{{ $inmueble->direccion }}" required 
                       style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
            </div>

            <div style="margin-bottom:15px;">
                <label style="font-weight:bold;">Precio:</label>
                <input type="number" name="precio" value="{{ $inmueble->precio }}" required 
                       style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
            </div>

            <div style="margin-bottom:15px;">
                <label style="font-weight:bold;">Tipo:</label>
                <select name="tipo" required
                    style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
                    <option value="Casa" {{ $inmueble->tipo == 'Casa' ? 'selected' : '' }}>Casa</option>
                    <option value="Apartamento" {{ $inmueble->tipo == 'Apartamento' ? 'selected' : '' }}>Apartamento</option>
                    <option value="Apartaestudio" {{ $inmueble->tipo == 'Apartamento' ? 'selected' : '' }}>Apartaestudio</option>
                    <option value="Lote" {{ $inmueble->tipo == 'Lote' ? 'selected' : '' }}>Lote</option>
                    <option value="Oficina" {{ $inmueble->tipo == 'Oficina' ? 'selected' : '' }}>Oficina</option>
                    <option value="Local" {{ $inmueble->tipo == 'Local' ? 'selected' : '' }}>Local</option>
                    <option value="Finca" {{ $inmueble->tipo == 'Finca' ? 'selected' : '' }}>Finca</option>
                </select>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-weight:bold;">Imagen (opcional):</label>
                <input type="file" name="imagen" style="width:100%; border:none; margin-top:5px;">
                @if($inmueble->imagen)
                    <p style="margin-top:5px;">
                        Imagen actual: 
                        <a href="{{ asset('storage/' . $inmueble->imagen) }}" target="_blank">👁️ Ver</a>
                    </p>
                @endif
            </div>

            <div style="text-align:center;">
                <button type="submit" 
                        style="background-color:#28a745; color:white; padding:10px 25px; border:none; border-radius:8px; font-size:16px; font-weight:bold; cursor:pointer; transition:0.3s;">
                    💾 Actualizar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection