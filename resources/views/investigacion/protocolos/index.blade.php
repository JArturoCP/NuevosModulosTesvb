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

                                
                                <button type="button"  data-toggle="modal" data-target="#modal_add_protocolo" class="btn btn-success btn-rounded btn-icon">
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
                                <table class="table">
                                    <label for="archivo_pdf">Protocolos</label>
                                    
                                    <thead>
                                    <tr>

                                        <th scope="col">Protocolo </th>
                                        <th scope="col">Titulo</th>
                                        <th scope="col">Fecha de inicio</th>
                                        <th scope="col">Fecha de termino </th>
                                        
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>Revision Bibliografica</td>
                                        <td>07/03/2022</td>
                                        <td> 20/03/2022</td>
                                        <td>
                                            <button type="button" class="btn btn-danger">Eliminar
                                                <i class="bi bi-archive-fill"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <input type="submit" class="btn btn-warning" value="Editar ">
                                                <i class="bi bi-archive-fill"></i>
                                            </button>
                                        </td>

                                    </tr>
                                    <tr>
                                        <th scope="row">2</th>
                                        <td>Planificacion del Estudio</td>
                                        <td>01/04/2022</td>
                                        <td>15/04/2022</td>
                                        <td>
                                            <button type="button" class="btn btn-danger">Eliminar
                                                <i class="bi bi-archive-fill"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <input type="submit" class="btn btn-warning" value="Editar ">
                                            <i class="bi bi-archive-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <i class="bi bi-eye-fill"></i>

                                    </tr>
                                    <i class="bi bi-eye-fill"></i>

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

@endsection