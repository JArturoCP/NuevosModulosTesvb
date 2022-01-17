@extends('layouts.template')
@section('template_title')
    Plan Producto
@endsection
@section('content')
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Productos Esperados</h1>
                    <button type="button" action="{{route('plan-productos.create')}}" data-toggle="modal"
                            data-target="#myModal" class="btn btn-secondary">
                        <i data-toggle="tooltip" data-placement="top" title="Agregar Producto Esperado"
                           class="fas fa-plus-circle"></i>
                    </button>
                </div>
            </header>
            <div class="w3-container">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  ">
                            <thead class="thead">
                            <tr>
                                <th>#</th>
                                <th>Producto Esperado</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($planProductos as $planProducto)
                                <tr>
                                    <td>{{ $planProducto->id_producto }}</td>
                                    <td>{{ $planProducto->descripcion }}</td>
                                    <td>
                                        <form
                                            action="{{ route('plan-productos.destroy',$planProducto->id_producto) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button data-toggle="tooltip" data-placement="left"
                                                    title="Eliminar Producto Esperado"
                                                    type="submit"
                                                    class="btn btn-danger btn-sm"><i
                                                    class="fas fa-trash-alt"></i></button>
                                        </form>
                                        <a data-toggle="tooltip" data-placement="bottom"
                                           title="Editar Producto Esperado"
                                           type="button"
                                           style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                           href="{{ route('plan-productos.edit',$planProducto->id_producto) }}"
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
            {!! $planProductos->links() !!}
        </div>
    </div>
    @include("plan-producto.create")
    @include("plan-producto.edit")
@endsection
