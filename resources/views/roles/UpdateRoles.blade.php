@extends('layouts.template')

@section("libros")
    active
@endsection

@section("content")
    <div class="w3-container">
        <div class="w3-card-4" style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white; font-size: 1.75rem;">Editar Rol</h1>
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
                    {!! Form::model($role, ['method' => 'PATCH','route' => ['roles.update', $role->id]]) !!}
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group" style="width: 10cm">
                                <label for="">Nombre del Rol:</label>
                                {!! Form::text('name', null, array('class' => 'form-control')) !!}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-9 col-md-9">
                                <div class="form-group">
                                    <label for="email">Permisos</label><br/>
                                    <div>
                                        <button type="button" id="marcarTodosBtn" style="background-color: #0074D9; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Marcar Todos</button>
                                    </div>
                                    <div class="card-deck" style="width: 27cm">
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Planeaciones - Ver</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Ver-Planeacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Ver-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <!-- Agrega aquí las tres columnas restantes para Planeaciones -->

                                        <!-- Columna para Crear -->
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Planeaciones - Crear</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Crear-Planeacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Crear-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Editar -->
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Planeaciones - Editar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Editar-Planeacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Editar-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Borrar -->
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Planeaciones - Borrar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Borrar-Planeacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Borrar-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Investigaciones -->
                                    <div class="card-deck" style="width: 27cm">
                                        <div class="card" style="width:300px">
                                            <div class="card-header">Investigaciones - Ver</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Ver-Investigacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Ver-Investigacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Crear -->
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Investigaciones - Crear</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Crear-Investigacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Crear-Investigacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Editar -->
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Investigaciones - Editar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Editar-Investigacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Editar-Investigacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <!-- Columna para Borrar -->
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Investigaciones - Borrar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Borrar-Investigacion'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('Borrar-Investigacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <button type="submit" class="mt-3 btn btn-primary text-capitalize border border-left border-right border-top border-bottom border-light rounded-lg active text-decoration-non">Guardar</button>
                            </div>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>

        <script>
            var todoMarcado = false;

            document.getElementById('marcarTodosBtn').addEventListener('click', function() {
                var checkboxes = document.querySelectorAll('input[type="checkbox"]');


                if (!todoMarcado) {
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = true;
                    });
                    todoMarcado = true;
                } else {
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = false;
                    });
                    todoMarcado = false;
                }
            });
        </script>

@endsection
