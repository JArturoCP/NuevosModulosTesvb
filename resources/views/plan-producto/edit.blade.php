@extends('layouts.app')

@section('template_title')
    Update Plan Producto
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                @includeif('partials.errors')

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">Update Plan Producto</span>
                    </div>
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
@endsection
