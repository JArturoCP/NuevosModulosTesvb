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
                                {{ __('Evaluaciones ') }}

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
                                    <label for="archivo_pdf"></label>
                                    
                                        <div class="card" style="width: 18rem;">
                                        <img class="card-img-top" src="..." alt="">
                                        <div class="card-body">
                                            <h5 class="card-title">Agregar Evidencias</h5>
                                            <p class="card-text">Procede a agregar el archivo</p>
                                            <a href="#" class="btn btn-primary">Selecionar archivo</a>
                                        </div>
                                        </div>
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