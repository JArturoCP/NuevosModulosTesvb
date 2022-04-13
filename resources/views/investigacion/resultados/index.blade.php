@extends('layouts.template')

@section('template_title')
    Resultados
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Resultados') }}
                            </span>
                            <button type="button"  data-toggle="modal" data-target="#modal_resultados" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                       
                        <table class="table table-light">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Descripcion</th>
                                    <th>Acciones</th>
                                    
                                </tr>
                            </thead>

                             <tbody>

                                @foreach ($resultados as $resultado)

                                <tr>
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{ $resultado->descripcion_r }}</td>

                                                <td>
                                                    <form action="{{route('resultados.destroy',$resultado->id_resultado)}}" method="post">
                                                    {{ csrf_field() }}
                                                    {{ method_field('DELETE') }}

                                                        <button data-toggle="tooltip" data-placement="left"
                                                            title="Eliminar "
                                                            type="submit"
                                                            class="btn btn-danger btn-sm"><i
                                                            class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                        
                                                    <a data-toggle="tooltip" data-placement="bottom"
                                                        title="Editar"
                                                        type="button"
                                                        style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                                        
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
        </div>
    </div>
    @include("investigacion.resultados.create")

@endsection