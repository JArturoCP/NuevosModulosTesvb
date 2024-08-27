@extends('layouts.template')
@section('template_title')
    Plan estrategias
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Estrategias') }}
                            </span>
                            <button type="button" data-toggle="modal" data-target="#open_modal_estrategia"
                                    class="btn btn-secondary">
                                <i data-toggle="tooltip" data-placement="top" title="Agregar Estrategia"
                                   class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($planEstrategias as $planEstrategia)
                                    <tr>
                                        <th>{{ $loop->index + 1 }}</th>
                                        <td>{{ $planEstrategia->estrategias }}</td>
                                        <td>
                                            <form action="{{ route('plan-estrategia.destroy', $planEstrategia->id_estrategia) }}"
                                                  method="POST" style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Estás seguro de eliminar esta estrategia?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                            <button type="button" data-toggle="modal"
                                                    data-target="#editModal{{ $planEstrategia->id_estrategia }}"
                                                    class="btn btn-secondary btn-sm">
                                                <i data-toggle="tooltip" data-placement="top" title="Editar Estrategia"
                                                   class="far fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @include('planeaciones.plan-estrategia.edit', ['planEstrategia' => $planEstrategia])
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $planEstrategias->links() !!}
            </div>
        </div>
    </div>
    @include("planeaciones.plan-estrategia.create")
@endsection
