 <!--  jovenes -->
 @extends('layouts.template')

@section('template_title')
    Registrar Protocolo
@endsection

@section('content')
    <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <div style="display: flex; justify-content: space-between; align-items: center;">

                                <span id="card_title">
                                    {{ __('Protocolos') }}
                                </span>

                                
                                <button type="button"  data-toggle="modal" data-target="#modal_prot" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                                </button>
                            </div>
                        </div>
                        @if ($message = Session::get('success'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif
                                <!-- -->
                                <table class="table ">
                                    <thead class="text-primary ">
                                    <th>ID</th>
                                    <th>Titulo</th>
                                    
                                    <th>Fecha de Inicio</th>
                                    <th>Fecha de Termino</th>
                                    <th>Clave de Registro</th>
                                    <th class="text-right">Acciones</th>
                                    </thead>
                                    <tbody>
                                    @foreach ($protocolos as $Protocolo)
                                        <tr>
                                        <td>{{ $Protocolo->id_protocolo}}</td>
                                        <td>{{ $Protocolo->titulo }}</td>
                                        
                                        <td>{{ $Protocolo->f_inicio}}</td>
                                        <td>{{ $Protocolo->f_fin}}</td>
                                        <td>{{ $Protocolo->clave_registro}}</td>
                                        
                                        <td class="td-actions text-right">
                                            
                                            <a href="{{ route('protocolos.show', $Protocolo->id_protocolo) }}" class="btn btn-info" data-toggle="modal" data-target="#ModalPDF"><i class="material-icons">Ver</i></a>
                                          
                                            <a href="{{ route('protocolos.edit', $Protocolo->id_protocolo) }}" class="btn btn-warning"><i class="material-icons">editar</i></a>
                                            
                                            <form action="{{ route('protocolos.destroy', $Protocolo->id_protocolo) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Seguro?')">
                                            @csrf
                                            @method('DELETE')
                                                <button class="btn btn-danger" type="submit" rel="tooltip">
                                                <i class="material-icons">delete</i>
                                                </button>
                                            </form>
                                            
                                        </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>                 
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@include("investigacion.protocolos.create")
@include("investigacion.protocolos.show")

@endsection