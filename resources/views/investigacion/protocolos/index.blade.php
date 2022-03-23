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
                    





                    <div class="card-body">
                        
                        
                    <nav class="navbar navbar-expand-lg navbar-light bg-light">
                            <div class="container-fluid">
                                <a class="navbar-brand" href="#">Protocolos </a>


                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                                </button>


                                <div class="collapse navbar-collapse" id="navbarNav">
                                <ul class="navbar-nav">
                                    
                                    <li class="nav-item">
                                    <a class="nav-link" href="#">Evaluaciones</a>
                                    </li>
                                    <li class="nav-item">
                                    <a class="nav-link" href="#">Evidencias</a>
                                    </li>
                                    
                                </ul>
                                </div>
                            </div>
                            </nav>




 <!-- Custom fonts for this 

                        <form>
                            
                            <div class="form-row mt-3">
                                    <div class="col">
                                        <label for="titulo">Titulo</label>
                                        <textarea id="titulo" name="titulo" class="form-control">
                                        </textarea>
                                    </div>

                                    <div class="form-floating">
                                        </select>
                                        <label for="floatingSelect">Línea de Investigación</label>
                                        <select class="form-select" id="floatingSelect" aria-label="Floating label select example">
                                            <option selected>Selecciona una línea de Investigacion</option>
                                            <option value="1">Sociedad y Cultura</option>
                                            <option value="2">Educacion</option>
                                            <option value="3">Filosofía</option>
                                    </div>
                                <div class="form-row mt-3">
                                    <div class="col">
                                            <label for="resumen">Resumen</label>
                                            <textarea id="resumen" name="resumen" class="form-control">
                                            </textarea>
                                    </div>
                                     </div>
                                </div>

                                <div class="form-row mt-3">
                                    <div class="col">
                                        <label for="f_inicio">Fecha de inicio</label>
                                        <input type="date" class="form-control" name="f_inicio" placeholder="Fecha de inicio">
                                    </div>
                                    <div class="col">
                                        <label for="f_final">Fecha de termino</label>
                                        <input type="date" class="form-control" name="f_final" placeholder="Fecha de Termino">
                                    </div>


                                    <div class="col">
                                        <label for="f_final">Selecciona el protocolo en archivo PDF</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="archivo_pdf" name="archivo_pdf" >
                                            <label class="custom-file-label" for="archivo_pdf">Selecciona un archivo</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row mx-3 d-md-block ">
                                    <input type="submit" class="btn btn-success" value="Guardar">
                                </div>
template-->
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