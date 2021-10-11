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
                                {{ __('Productos') }}
                            </span>

                             
                              <button type="button" action="{{route('plan-productos.create')}}" data-toggle="modal" data-target="#myModal" class="btn btn-success btn-rounded btn-icon">
                                 <i class="ti-plus"></i>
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
                                                <form action="{{ route('plan-productos.destroy',$planProducto->id_productos) }}" method="POST">
                                                    <button type="button" href="{{ route('plan-productos.edit',$planProducto->id_productos) }}" data-toggle="modal" data-target="#editModal" class="btn btn-sm btn-success" ><i class="fa fa-fw fa-edit"></i> Edit</button>
                                                    
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-fw fa-trash"></i> Delete</button>
                                                </form>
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
    <!--  MODAL AGREGAR-->
    <div class="container">
                                
                                <div class="modal fade" id="myModal" role="dialog">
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
                                                                    <form method="POST" action="{{ route('plan-productos.store') }}"  role="form" enctype="multipart/form-data">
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
    </div>
     <!--  MODAL EDITAR-->
     <div class="container">
                                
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
    </div>
@endsection
