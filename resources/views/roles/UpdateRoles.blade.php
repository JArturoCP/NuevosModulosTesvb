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
                                        <button type="button" style="background-color: #0074D9; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;" onclick="marcarTodos()">Marcar Todos</button>
                                    </div>
                                    <div class="card-deck" style="width: 27cm">
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Ver</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Ver'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}" {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('ver', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Crear</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Crear'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}" {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('crear', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Editar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Editar'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}" {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('editar', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="card" style="width: 300px">
                                            <div class="card-header">Eliminar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Borrar'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}" {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} id="permission_{{ $role->id }}_{{ $value->id }}">
                                                            {{ str_replace('eliminar', '', $value->name) }}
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
    </div>

    <script>
        function marcarTodos() {
            var checkboxes = document.querySelectorAll('input[type="checkbox"]');
            for (var i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = true;
                localStorage.setItem(checkboxes[i].id, true);
            }
        }

        window.onload = function() {
            var checkboxes = document.querySelectorAll('input[type="checkbox"]');
            for (var i = 0; i < checkboxes.length; i++) {
                var checkboxId = checkboxes[i].id;
                if (localStorage.getItem(checkboxId) === "true") {
                    checkboxes[i].checked = true;
                } else {
                    checkboxes[i].checked = false;
                }

                checkboxes[i].addEventListener('change', function() {
                    localStorage.setItem(this.id, this.checked);
                });
            }
        }
    </script>
@endsection
