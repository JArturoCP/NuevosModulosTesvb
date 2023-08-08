@extends('layouts.template')

@section('template_title')
    Plan Estrategias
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

                             
                              <button type="button"  data-toggle="modal" data-target="#open_modal_add_e" class="btn btn-success btn-rounded btn-icon">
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
                                            
                                            
											<td>{{ $planEstrategia->id_estrategias }}</td>
											<td>{{ $planEstrategia->id_tema_sesion }}</td>
                                            <td>{{ $planEstrategia->estrategias }}</td>
                                             
                                            <td>
                                               
                                                    
                                                    <button type="button" style="width: 31px; margin-left: 40%;" class="btn btn-danger btn-sm" data-toggle = "modal" data-target = "#confirm-delete{{ $planEstrategia->id_estrategias }}" ><i class="fas fa-trash-alt">
                                                    </i></button>
                                                    <div class="modal fade" id="confirm-delete{{ $planEstrategia->id_estrategias }}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    Eliminar Registro
                                                                </div>
                                                                <div class="modal-body">
                                                                    Esta seguro de Eliminar este Registro?
                                                                </div>
                                                                <div class="modal-footer" >
                                                                    <form action="{{ route('plan-estrategias.destroy',$planEstrategia->id_estrategias) }}" method="POST">
                                                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                        {{ csrf_field() }}
                                                                        {{ method_field('DELETE') }}
                                                                        <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                
                                                <a type="button"  href="{{ route('plan-estrategias.edit',$planEstrategia->id_estrategias) }}" class="btn btn-sm btn-success" ><i class="far fa-edit"></i> </a>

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
    <!--  MODAL AGREGAR-->

     <!--  MODAL EDITAR-->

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
                                                                    <form method="POST" action="{{ route('plan-productos.update', $planProducto->id_productos) }}"  role="form" enctype="multipart/form-data">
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
