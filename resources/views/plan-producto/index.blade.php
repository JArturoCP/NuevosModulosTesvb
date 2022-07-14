    <!--  feer-->
@extends('layouts.template')

@section('template_title')
    Plan Producto      
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Productos Academicos') }}
                            </span>


                            <button type="button" action="{{route('plan-producto.create')}}" data-toggle="modal"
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


                                    <th>#</th>
                                    <th>Producto Esperado</th>


                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach ($planProductos as $planProducto)
                                    <tr>


                                        <td>{{ $planProducto->id_productos }}</td>
                                        <td>{{ $planProducto->descripcion }}</td>
                                        
                                        <td> 
                                                <button type="button" style="width: 31px; margin-left: 40%;" class="btn btn-danger btn-sm" data-toggle = "modal" data-target = "#confirm-delete{{$planProducto->id_productos}}" ><i class="fas fa-trash-alt">
                                                    </i></button>
                                                <div class="modal fade" id="confirm-delete{{$planProducto->id_productos}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                Eliminar Registro
                                                            </div>
                                                            <div class="modal-body">
                                                                Esta seguro de Eliminar este Registro?
                                                            </div>
                                                            <div class="modal-footer" >
                                                                <form action="{{ route('plan-producto.destroy',$planProducto->id_productos)}}" method="POST">
                                                                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                    {{ csrf_field() }}
                                                                    {{ method_field('DELETE') }}
                                                                    <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            
                                            <a type="button" style="width: 31px;   margin-left: 40%;margin-top: 10px"
                                               href="{{ route('plan-producto.edit',$planProducto->id_productos) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i> </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
                {!! $planProductos->links() !!}
            </div>
        </div>
    </div>
    @include("plan-producto.create")

    @include("plan-producto.edit")
    <!--  MODAL AGREGAR-->

    <!--  MODAL EDITAR-->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                                         <h4 class = "modal-title" id = "deleteModalLabel"> Cuadro de confirmación </ h4>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                                                         <label class = "control-label"> ¿Está seguro de que desea eliminar? </ etiqueta>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                                         <button type = "button" class = "btn btn-default" data-despeds = "modal"> Atrás </ button>
                                         <button type = "button" class = "btn btn-primary"> Confirmar </ button>
                </div>
            </div>
        </div>
    {{--
       <div class="modal fade" id="editModal" role="dialog">
           <div class="modal-dialog">

               <!-- Modal content-->
               <div class="modal-content">
                   <div class="modal-header">
                       <button type="button" class="close" data-dismiss="modal">&times;</button>
                           <h4 class="modal-title">Agregar Producto Esperado</h4>
                   </div>
                   <div class="modal-body">
                       <section class="content container-fluid">
                           <div class="row">
                               <div class="col-md-12">

                                   @includeif('partials.errors')

                                   <div class="card card-default">

                                       <div class="card-body">
                                           <form method="POST" action="{{ route('plan-producto.update', $planProducto->id_productos) }}"  role="form" enctype="multipart/form-data">
                                           {{ method_field('PATCH') }}
                                               @csrf

                                               @include('plan-producto.form')


                                           </form>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </section>
                   </div>
                   <div class="modal-footer">
                   </div>

               </div>
           </div>
       </div>
       --}}

@endsection
