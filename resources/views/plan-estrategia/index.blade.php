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
                            <button type="button" action="{{route('plan-productos.create')}}" data-toggle="modal"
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
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>Tema Sesion</th>
                                    <th>Estrategia</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($planEstrategias as $planEstrategia)
                                    <tr>
                                        <td>{{ $planEstrategia->id_estrategia }}</td>
                                        <td>{{ $planEstrategia->id_tema_sesion }}</td>
                                        <td>{{ $planEstrategia->estrategias }}</td>
                                        <td>
                                            <form
                                                action="{{ route('plan-estrategias.destroy',$planEstrategia->id_estrategia) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('seguro?')"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </form>
                                            <a type="button"
                                               style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                               href="{{ route('plan-estrategias.edit',$planEstrategia->id_estrategia) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i> </a>
                                        </td>
                                    </tr>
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
    @include("plan-estrategias.create")
    @include("plan-estrategias.edit")
@endsection
