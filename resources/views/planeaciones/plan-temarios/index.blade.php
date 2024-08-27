@extends('layouts.template')
@section('template_title')
    Temarios
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Temarios') }}
                            </span>
                            <button type="button" action="{{route('plan-temarios.create')}}" data-toggle="modal"
                                    data-target="#myModal" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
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
                                    <th>No.</th>
                                    <th>Materia</th>
                                    <th>Competencia a Desarrollar</th>
                                    <th>Enlace</th>
                                    <th>Fuentes de Informacion</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($planTemarios as $planTemario)
                                    <tr>
                                        <td>{{ $planTemario->id_temario }}</td>
                                        <td>{{ $planTemario->nombre }}</td>
                                        <td>{{ $planTemario->competencia_d }}</td>
                                        <td>{{ $planTemario->enlace }}</td>
                                        <td>{{ $planTemario->fuentes_i }}</td>
                                        <td>
                                            <form action="{{ route('plan-temarios.destroy',$planTemario->id_temario) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"><i
                                                            class="fas fa-trash-alt"></i></button>
                                            </form>
                                            <a type="button"
                                               style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                               href="{{ route('plan-temarios.edit',$planTemario->id_temario) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $planTemarios->links() !!}
            </div>
        </div>
    </div>
    @include("planeaciones.plan-temarios.create")
    @include("plan-temarios.edit")
@endsection
