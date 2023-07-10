@extends('layouts.template')

@section('template_title')
    Plan dias no laborales
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card border-left-primary">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Fechas de Periodo Vacacional') }}
                            </span>
                            <button type="button" action="{{route('dias_vacaciones.create')}}" data-toggle="modal"
                                    data-target="#open_modal_add_e" class="btn btn-success btn-rounded btn-icon">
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
                            <table class="table">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>Fecha de Inicio</th>
                                    <th>Fecha de fin</th>
                                    <th>Periodo</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach ($planDiasVacaciones as $f)
                                    <tr>
                                        <th>{{$loop->index+1}}</th>
                                        <td>{{ $f->f_inicio }}</td>
                                        <td>{{ $f->f_final }}</td>
                                        <td>{{ $f->periodo->periodo}}</td>

                                        <td>
                                            <form
                                                action="{{ route('dias_vacaciones.destroy',$f->id_vacaciones) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </form>
                                            <a type="button"
                                               style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                               href="{{ route('dias_vacaciones.edit',$f->id_vacaciones) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i> </a>

                                        </td>
                                    </tr>

                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include("Dias_vacaciones.create")
    @include("Dias_vacaciones.edit")
@endsection
