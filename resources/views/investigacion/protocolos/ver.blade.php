@extends('layouts.template')

@section('template_title')
    Registrar Protocolo
@endsection

@section('content')
<div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Protocolos ') }}

                            </span>
                           
                        </div>
                    </div>

                    <div class="card-body">
                    <nav class="navbar navbar-expand-lg navbar-light bg-light">
                            <div class="container-fluid">
                                <a class="navbar-brand" href="#">|</a>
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
                                <table class="table">
                                    <label for="archivo_pdf">Protocolos</label>
                                    
                                    <thead>
                                    <tr>

                                        <th scope="col"># </th>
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
@endsection