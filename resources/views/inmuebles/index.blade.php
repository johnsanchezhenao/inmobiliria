@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="text-align:center; background:linear-gradient(135deg,#28a745,#20c997); color:white; 
               padding:15px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.2);">
        🏠 Listado de Inmuebles
    </h1>

    <div style="text-align:center; margin:25px 0;">
        <a href="{{ route('inmuebles.create') }}" 
           style="background:linear-gradient(135deg,#28a745,#20c997); color:white; padding:12px 25px; 
                  border-radius:8px; text-decoration:none; font-weight:bold; letter-spacing:0.5px; 
                  transition:all 0.3s ease;">
            ➕ Crear nuevo inmueble
        </a>
    </div>

    <!-- 🔽 FORMULARIO DE FILTRO -->
    <div style="display:flex; justify-content:center; margin-bottom:20px;">
        <form method="GET" action="{{ route('inmuebles.index') }}" 
              style="display:flex; gap:10px; align-items:center;">
            <label for="tipo" style="font-weight:bold; color:#2c3e50;">Filtrar por tipo:</label>
            <select name="tipo" id="tipo" 
                    style="padding:8px 12px; border:1px solid #ccc; border-radius:8px;">
                <option value="">Todos</option>
                <option value="Casa" {{ request('tipo') == 'Casa' ? 'selected' : '' }}>Casa</option>
                <option value="Apartamento" {{ request('tipo') == 'Apartamento' ? 'selected' : '' }}>Apartamento</option>
                <option value="Apartaestudio" {{ request('tipo') == 'Apartaestudio' ? 'selected' : '' }}>Apartaestudio</option>
                <option value="Local" {{ request('tipo') == 'Local' ? 'selected' : '' }}>Local</option>
                <option value="Lote" {{ request('tipo') == 'Lote' ? 'selected' : '' }}>Lote</option>
                <option value="Oficina" {{ request('tipo') == 'Oficina' ? 'selected' : '' }}>Oficina</option>
                <option value="Finca" {{ request('tipo') == 'Finca' ? 'selected' : '' }}>Finca</option>
            </select>

            <button type="submit" 
                    style="background-color:#28a745; color:white; border:none; padding:8px 15px; 
                           border-radius:8px; cursor:pointer; transition:0.3s;">
                🔍 Filtrar
            </button>
        </form>
    </div>

    @if(session('success'))
        <div style="color:#155724; background-color:#d4edda; border:1px solid #c3e6cb; 
                    border-radius:8px; text-align:center; padding:10px; width:80%; margin:auto; font-weight:bold;">
            {{ session('success') }}
        </div>
    @endif

    @php
        // 🔎 Aplica el filtro si se envió el parámetro "tipo"
        $inmueblesFiltrados = $inmuebles;
        if (request('tipo')) {
            $inmueblesFiltrados = $inmuebles->where('tipo', request('tipo'));
        }
    @endphp

    @if($inmueblesFiltrados->isEmpty())
        <p style="text-align:center; font-size:18px; color:#555;">No hay inmuebles del tipo seleccionado.</p>
    @else
        <div style="display:flex; justify-content:center; margin-top:30px;">
            <table style="border-collapse:collapse; width:95%; max-width:1100px; text-align:center; 
                          box-shadow:0 5px 15px rgba(0,0,0,0.1); border-radius:15px; overflow:hidden; 
                          font-family:'Segoe UI',sans-serif; font-size:15px;">
                <thead style="background:linear-gradient(135deg,#28a745,#20c997); color:white;">
                    <tr>
                        <th style="padding:12px;">ID</th>
                        <th style="padding:12px;">Título</th>
                        <th style="padding:12px;">Tipo</th>
                        <th style="padding:12px;">Descripción</th>
                        <th style="padding:12px;">Dirección</th>
                        <th style="padding:12px;">Precio</th>
                        <th style="padding:12px;">Imagen</th>
                        <th style="padding:12px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inmueblesFiltrados as $inmueble)
                        <tr style="background-color:#ffffff; transition:background-color 0.3s;">
                            <td style="padding:12px;">{{ $inmueble->id }}</td>
                            <td style="padding:12px;">{{ $inmueble->titulo }}</td>
                            <td style="padding:12px;">{{ $inmueble->tipo }}</td>
                            <td style="padding:12px;">{{ $inmueble->descripcion }}</td>
                            <td style="padding:12px;">{{ $inmueble->direccion }}</td>
                            <td style="padding:12px; color:#28a745; font-weight:bold;">
                                ${{ number_format($inmueble->precio, 0, ',', '.') }}
                            </td>
                            <td style="padding:12px;">
                                @if($inmueble->imagen)
                                    <a href="{{ asset('storage/' . $inmueble->imagen) }}" 
                                       target="_blank" style="color:#20c997; text-decoration:none;">👁️ Ver</a>
                                @else
                                    <span style="color:gray;">Sin imagen</span>
                                @endif
                            </td>
                            <td style="padding:12px;">
                                <a href="{{ route('inmuebles.edit', $inmueble) }}" style="margin-right:10px; text-decoration:none; color:#007bff;">✏️ Editar</a>
                                <form action="{{ route('inmuebles.destroy', $inmueble) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('¿Eliminar este inmueble?')" 
                                            style="background:none; border:none; color:red; cursor:pointer;">
                                        🗑️ Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection