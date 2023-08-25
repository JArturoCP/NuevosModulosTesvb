@extends('layouts.template')

@section("usuarios")
    active
@endsection
@section("content")
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Actualizar Usuario</h1>
                    <button onclick="window.history.back()" class="btn btn-secondary">Regresar</button>
                </div>
            </header>
            <div class="w3-container">
                @if ($errors->any())
                    <div class="alert alert-dark alert-dismissible fade show" role="alert">
                        <strong>¡Revise los campos!</strong>
                        @foreach ($errors->all() as $error)
                            <span class="badge badge-danger">{{ $error }}</span>
                        @endforeach
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="card-body" style="justify-content: center">
                        {!! Form::model($user, ['method' => 'PATCH','route' => ['usuarios.update', $user->id]]) !!}
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="name">Nombre</label>
                                    {!! Form::text('name', null, array('class' => 'form-control')) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="email">E-mail</label>
                                    {!! Form::text('email', null, array('class' => 'form-control')) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    {!! Form::password('password', array('class' => 'form-control')) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label for="">Roles</label>
                                    <br>
                                    @foreach ($roles as $key => $value)
                                        <div class="checkbox" style="display: inline-block">
                                            <label>
                                                {!! Form::checkbox('roles[]', $key, in_array($key, $userRole), ['class' => 'form-control']) !!} {{ $value }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-10 my-1 text-center">
                                <button type="submit" class="btn btn-dark text-capitalize border border-left border-right
                            border-top border-bottom border-light rounded-lg active text-decoration-none">Guardar</button>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                    </div>
                </div>
            </div>
    <style>
        .form-control {
            width: 50%; /*ancho del input*/
            height: 35%; /*altura del input*/
        }
    </style>
@endsection
