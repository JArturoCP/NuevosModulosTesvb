@extends('layouts.app')

@section('template_title')
    {{ $planProducto->name ?? 'Show Plan Producto' }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">Show Plan Producto</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('plan-productos.index') }}"> Back</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Productos:</strong>
                            {{ $planProducto->id_productos }}
                        </div>
                        <div class="form-group">
                            <strong>Descripcion:</strong>
                            {{ $planProducto->descripcion }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
