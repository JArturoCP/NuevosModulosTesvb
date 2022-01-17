@extends('layouts.template')
@section('template_title')
    Unidades
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Unidades') }}
                            </span>
                            <button type="button" action="{{route('plan-unidades.create')}}" data-toggle="modal"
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
                                    <th>Unidad</th>
                                    <th>Numero</th>
                                    <th>Nombre</th>
                                    <th>Id Temarios</th>
                                    <th>Competencia</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($planUnidades as $planUnidade)
                                    <tr>
                                        <td>{{ $planUnidade->id_unidad }}</td>
                                        <td>{{ $planUnidade->numero }}</td>
                                        <td>{{ $planUnidade->nombre }}</td>
                                        <td>{{ $planUnidade->enlace }}</td>
                                        <td>{{ $planUnidade->competencia }}</td>
                                        <td>
                                            <form action="{{ route('plan-unidades.destroy',$planUnidade->id_unidad) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </form>
                                            <a type="button"
                                               style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                               href="{{ route('plan-unidades.edit',$planUnidade->id_unidad) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i> </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $planUnidades->links() !!}
            </div>
        </div>
    </div>
    @include("plan-unidades.create")
    @include("plan-unidades.edit")
@endsection
