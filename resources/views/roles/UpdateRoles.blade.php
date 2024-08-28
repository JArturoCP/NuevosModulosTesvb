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
                    {!! Form::model($role, ['method' => 'PATCH', 'route' => ['roles.update', $role->id]]) !!}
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
                                    <div style="display: flex; gap: 10px;">
                                        <button type="button" id="marcarTodosBtn" style="background-color: #0074D9; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Marcar Todos</button>
                                        <button type="button" id="marcarPlaneacionesBtn" style="background-color: #0074D9; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Marcar Planeaciones</button>
                                        <button type="button" id="desmarcarPlaneacionesBtn" style="background-color: #FF4136; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; display: none;">Desmarcar Planeaciones</button>
                                        <button type="button" id="marcarInvestigacionesBtn" style="background-color: #0074D9; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Marcar Investigaciones</button>
                                        <button type="button" id="desmarcarInvestigacionesBtn" style="background-color: #FF4136; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; display: none;">Desmarcar Investigaciones</button>
                                    </div>
                                    <input type="text" id="search" placeholder="Buscar permisos..." style="margin: 10px 0; padding: 5px; width: 100%; border: 1px solid #ccc; border-radius: 4px;">
                                    <div class="card-deck" style="width: 27cm">
                                        <!-- Planeaciones -->
                                        <div class="card" data-category="Planeaciones" style="width: 300px">
                                            <div class="card-header">Planeaciones - Ver</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Planeacion Ver'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="planeacion-checkbox">
                                                            {{ str_replace('Ver-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Crear -->
                                        <div class="card" data-category="Planeaciones" style="width: 300px">
                                            <div class="card-header">Planeaciones - Crear</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Planeacion Crear'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="planeacion-checkbox">
                                                            {{ str_replace('Crear-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Editar -->
                                        <div class="card" data-category="Planeaciones" style="width: 300px">
                                            <div class="card-header">Planeaciones - Editar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Planeacion Editar'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="planeacion-checkbox">
                                                            {{ str_replace('Editar-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Borrar -->
                                        <div class="card" data-category="Planeaciones" style="width: 300px">
                                            <div class="card-header">Planeaciones - Borrar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Planeacion Borrar'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="planeacion-checkbox">
                                                            {{ str_replace('Borrar-Planeacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Investigaciones -->
                                    <div class="card-deck" style="width: 27cm">
                                        <div class="card" data-category="Investigaciones" style="width:300px">
                                            <div class="card-header">Investigaciones - Ver</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Investigacion Ver'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="investigacion-checkbox">
                                                            {{ str_replace('Ver-Investigacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Crear -->
                                        <div class="card" data-category="Investigaciones" style="width: 300px">
                                            <div class="card-header">Investigaciones - Crear</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Investigacion Crear'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="investigacion-checkbox">
                                                            {{ str_replace('Crear-Investigacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Editar -->
                                        <div class="card" data-category="Investigaciones" style="width: 300px">
                                            <div class="card-header">Investigaciones - Editar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Investigacion Editar'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="investigacion-checkbox">
                                                            {{ str_replace('Editar-Investigacion-', '', $value->name) }}
                                                        </label><br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Columna para Borrar -->
                                        <div class="card" data-category="Investigaciones" style="width: 300px">
                                            <div class="card-header">Investigaciones - Borrar</div>
                                            <div class="card-body" style="font-size: 12px">
                                                @foreach($permission as $value)
                                                    @if(str_contains($value->name, 'Investigacion Borrar'))
                                                        <label>
                                                            <input type="checkbox" name="permission[]" value="{{ $value->id }}"{{ in_array($value->id, $rolePermissions) ? 'checked' : '' }} class="investigacion-checkbox">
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
            function toggleCheckboxes(selector, shouldCheck) {
                var checkboxes = document.querySelectorAll(selector);
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = shouldCheck;
                });
                updateButtonStates(); // Update button states after toggling checkboxes
            }

            function updateButtonStates() {
                var planeacionCheckboxes = document.querySelectorAll('div.card[data-category="Planeaciones"] input[type="checkbox"]');
                var investigacionCheckboxes = document.querySelectorAll('div.card[data-category="Investigaciones"] input[type="checkbox"]');

                var planeacionesCheckedCount = Array.from(planeacionCheckboxes).filter(checkbox => checkbox.checked).length;
                var investigacionesCheckedCount = Array.from(investigacionCheckboxes).filter(checkbox => checkbox.checked).length;

                var planeacionesButtons = {
                    marcar: document.getElementById('marcarPlaneacionesBtn'),
                    desmarcar: document.getElementById('desmarcarPlaneacionesBtn')
                };

                var investigacionesButtons = {
                    marcar: document.getElementById('marcarInvestigacionesBtn'),
                    desmarcar: document.getElementById('desmarcarInvestigacionesBtn')
                };

                // Update Planeaciones buttons
                if (planeacionesCheckedCount > 0) {
                    planeacionesButtons.marcar.style.display = 'none';
                    planeacionesButtons.desmarcar.style.display = 'block';
                } else {
                    planeacionesButtons.marcar.style.display = 'block';
                    planeacionesButtons.desmarcar.style.display = 'none';
                }

                // Update Investigaciones buttons
                if (investigacionesCheckedCount > 0) {
                    investigacionesButtons.marcar.style.display = 'none';
                    investigacionesButtons.desmarcar.style.display = 'block';
                } else {
                    investigacionesButtons.marcar.style.display = 'block';
                    investigacionesButtons.desmarcar.style.display = 'none';
                }
            }

            document.getElementById('marcarTodosBtn').addEventListener('click', function() {
                var checkboxes = document.querySelectorAll('input[type="checkbox"]');
                var allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);
                toggleCheckboxes('input[type="checkbox"]', !allChecked);
            });

            document.getElementById('marcarPlaneacionesBtn').addEventListener('click', function() {
                var planeacionCards = document.querySelectorAll('div.card[data-category="Planeaciones"]');
                var allPlaneacionesChecked = Array.from(planeacionCards)
                    .flatMap(card => card.querySelectorAll('input[type="checkbox"]'))
                    .every(checkbox => checkbox.checked);
                var shouldCheck = !allPlaneacionesChecked;
                toggleCheckboxes('div.card[data-category="Planeaciones"] input[type="checkbox"]', shouldCheck);
            });

            document.getElementById('desmarcarPlaneacionesBtn').addEventListener('click', function() {
                toggleCheckboxes('div.card[data-category="Planeaciones"] input[type="checkbox"]', false);
            });

            document.getElementById('marcarInvestigacionesBtn').addEventListener('click', function() {
                var investigacionCards = document.querySelectorAll('div.card[data-category="Investigaciones"]');
                var allInvestigacionesChecked = Array.from(investigacionCards)
                    .flatMap(card => card.querySelectorAll('input[type="checkbox"]'))
                    .every(checkbox => checkbox.checked);
                var shouldCheck = !allInvestigacionesChecked;
                toggleCheckboxes('div.card[data-category="Investigaciones"] input[type="checkbox"]', shouldCheck);
            });

            document.getElementById('desmarcarInvestigacionesBtn').addEventListener('click', function() {
                toggleCheckboxes('div.card[data-category="Investigaciones"] input[type="checkbox"]', false);
            });

            document.getElementById('search').addEventListener('input', function() {
                var query = this.value.toLowerCase();
                var items = document.querySelectorAll('.card-body label');
                items.forEach(function(item) {
                    var text = item.textContent.toLowerCase();
                    item.style.display = text.includes(query) ? 'block' : 'none';
                });
                updateButtonStates(); // Update button states based on search results
            });

            // Initialize button states on page load
            document.addEventListener('DOMContentLoaded', function() {
                updateButtonStates();
            });
        </script>
@endsection
