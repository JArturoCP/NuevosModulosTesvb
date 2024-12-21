@extends('layouts.template')

@section("content")
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                Editar Evento
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('plan-eventos-sesion.update', $evento->id_evento) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="descripcion">Descripción del Evento</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" required>{{ $evento->descripcion }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('plan-eventos-sesion.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
