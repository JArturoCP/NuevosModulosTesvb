@extends('layouts.template')

@section("libros")
    active
@endsection
@section("content")
  <div class="py-5">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1><b>Actualizar Rol</b></h1>
          <form>
            <button type="button" style="background-color: #0074D9; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;" onclick="marcarTodos()">Marcar Todos</button>
        </form>
        </div>
      </div>
    </div>
  </div>
  <div class="container col-sm-12">
      <div class="row">
          <div class="d-flex">
              <div class="card-body">
                  <div>
                      <div class="container">
                          <div class="row">
                              <div class="col-md-12">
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
                                                  <div class="card-deck"  style="width: 27cm">
                                                      <div class="card" style="width: 300px" >
                                                          <div class="card-header">Ver</div>
                                                          <div class="card-body" style="font-size: 12px">
                                                              @foreach($permission as $value)
                                                                  @if(str_contains($value->name, 'Ver'))
                                                                      <label>{{ Form::checkbox('permission[]', $value->id, false, array('class' => 'name')) }}
                                                                          {{ str_replace('ver', '', $value->name) }}</label>
                                                                      <br/>
                                                                  @endif
                                                              @endforeach
                                                          </div>
                                                      </div>
                                                      <div class="card" style="font-size: 12px">
                                                          <div class="card-header">Crear</div>
                                                          <div class="card-body">
                                                              @foreach($permission as $value)
                                                                  @if(str_contains($value->name, 'Crear'))
                                                                      <label>{{ Form::checkbox('permission[]', $value->id, false, array('class' => 'name')) }}
                                                                          {{ str_replace('crear', '', $value->name) }}</label>
                                                                      <br/>
                                                                  @endif
                                                              @endforeach
                                                          </div>
                                                      </div>
                                                      <div class="card" style="font-size: 12px">
                                                          <div class="card-header">Editar</div>
                                                          <div class="card-body">
                                                              @foreach($permission as $value)
                                                                  @if(str_contains($value->name, 'Editar'))
                                                                      <label>{{ Form::checkbox('permission[]', $value->id, false, array('class' => 'name')) }}
                                                                          {{ str_replace('editar', '', $value->name) }}</label>
                                                                      <br/>
                                                                  @endif
                                                              @endforeach
                                                          </div>
                                                      </div>
                                                      <div class="card" style="font-size: 12px">
                                                          <div class="card-header">Eliminar</div>
                                                          <div class="card-body">
                                                              @foreach($permission as $value)
                                                                  @if(str_contains($value->name, 'Borrar'))
                                                                      <label>{{ Form::checkbox('permission[]', $value->id, false, array('class' => 'name')) }}
                                                                          {{ str_replace('eliminar', '', $value->name) }}</label>
                                                                      <br/>
                                                                  @endif
                                                              @endforeach
                                                          </div>
                                                      </div>
                                                  </div>

                                              </div>
                                          </div>
                                          <div class="col-xs-12 col-sm-12 col-md-12">
                                              <button type="submit" class="mt-3 btn btn-primary text-capitalize border border-left border-right
                            border-top border-bottom border-light rounded-lg active text-decoration-non">Guardar</button>
                                          </div>
                                      </div>
                                  </div>
                                      {!! Form::close()!!}
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <script>
          function marcarTodos() {
              var checkboxes = document.getElementsByTagName('input');
              for (var i=0; i<checkboxes.length; i++) {
                  if (checkboxes[i].type == 'checkbox') {
                      checkboxes[i].checked = !checkboxes[i].checked;
                  }
              }
          }
      </script>
  </div>

@endsection
