@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

<div class="row content-wrapper p-5">
    <div class="col">
        <div class="row">
            <div class="col text-center">
                <span class="text">
                    Antes de proporcionar la información solicitada, lea cuidadosamente cada uno de los rubros que contiene el presente formato.
                </span>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col">
                <span class="formatohelvetica h1" style="color: black; margin-left: -12px;">
                    Elaboración de informe.
                </span>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-7"></div>
            <div class="col-3 formatohelvetica grande mt-1" style="text-align: center">
                <span> FECHA DE ELABORACIÓN: </span>
            </div>
            <div class="col-2">
                <input type="text" name="f_elaboracion" class="form-control text-center" style="font-size: 1.1rem;" value="dd/mm/aaaa" readonly>
            </div>
        </div>
        <div class="row mt-3">
            <table id="tabla-institucion" class="tabla-informe">
                <tbody>
                    <tr>
                        <td class=" text formatohelvetica chico">Institución: Tecnológico de Estudios Superiores de Valle de Bravo</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="row mt-3" style="margin: 2rem;">
            <table id="tabla-responsable" class="tabla-informe">
                <tbody>
                <tr>
                    <td class="text formatohelvetica chico" style="max-width: 50%; min-width: 50%;">
                        <p class="text">Responsable del proyecto: Cesar Primero Huerta</p>
                        <p class="text mt-2">Correo electrónico: ísc.primeerocesar@gmail.com</p>
                    </td>
                    <td class="text formatohelvetica chico" style="max-width: 50%; min-width: 50%;">
                        <p class="text chico text-center">Titulo del proyecto: </p>
                        <p class="text mt-2">Detectar el nivel de estres sobre el docente en evaluaciones.</p>
                        <p class="text mt-2">Línea de investigación: Sistemas Web para el Procesamiento de Información Inteligente</p>
                    </td>
                </tr>
                <tr>
                    <td class="text formatohelvetica chico" style="max-width: 50%; min-width: 50%;">
                        <p class="text text-center">Clave de registro:</p>
                        <p class="text text-center">INVES0323-09</p>
                    </td>
                    <td class="text formatohelvetica chico" style="max-width: 50%; min-width: 50%;">
                        <p class="text text-center">Vigencia:</p>
                        <p class="text text-center">De: dd/mm/aaaa Hasta: dd/mm/aaaa</p>
                    </td>
                </tr>
                <tr>
                    <td class="text formatohelvetica chico" style="max-width: 50%; min-width: 50%;">
                        <p class="text text-center">Tipo de informe:</p>
                        <p class="text text-center">(X)Trimestral. ( )Final.</p>
                    </td>
                    <td class="text formatohelvetica chico" style="max-width: 50%; min-width: 50%;">
                        <p class="text text-center">Periodo del informe:</p>
                        <p class="text text-center">De: dd/mm/aaaa Hasta: dd/mm/aaaa</p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <div class="row">
            <table id="tabla-metas" class="tabla-informe">
                <thead>
                    <tr>
                        <th class="text formatohelvetica chico" style="max-width: 65%; min-width: 65%;">
                            <p class="text text-center"> Metas </p>
                        </th>
                        <th class="text formatohelvetica chico" style="max-width: 10%; min-width: 10%;">
                            <p class="text text-center"> Cantidad programada </p>
                        </th>
                        <th class="text formatohelvetica chico" style="max-width: 10%; min-width: 10%;">
                            <p class="text text-center"> Cantidad lograda </p>
                        </th>
                        <th class="text formatohelvetica chico" style="max-width: 15%; min-width: 15%;">
                            <p class="text text-center"> Documento de comprobación </p>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text formatohelvetica chico">
                            <p class="text text-center"> No hay metas programadas para este periodo </p>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row" style="margin-top: 2rem;">
            <table id="tabla-actividades" class="tabla-informe">
                <thead>
                <tr>
                    <th class="text formatohelvetica chico" style="max-width: 65%; min-width: 65%;">
                        <p class="text text-center"> Actividades programadas </p>
                    </th>
                    <th class="text formatohelvetica chico" style="max-width: 10%; min-width: 10%;">
                        <p class="text text-center"> Cantidad programada </p>
                    </th>
                    <th class="text formatohelvetica chico" style="max-width: 10%; min-width: 10%;">
                        <p class="text text-center"> Cantidad lograda </p>
                    </th>
                    <th class="text formatohelvetica chico" style="max-width: 15%; min-width: 15%;">
                        <p class="text text-center"> Documento de comprobación </p>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text formatohelvetica chico">
                        <p class="text text-center"> Desarrollo de algoritmos </p>
                    </td>
                    <td class="text formatohelvetica chico">
                        <p class="text text-center"> 1 </p>
                    </td>
                    <td class="text formatohelvetica chico">
                        <input type="number" class="form-control text-center">
                    </td>
                    <td class="text formatohelvetica chico">
                        <p class="text text-center"> Informe trimestral </p>
                        <!--<input type="file" id="archivo" name="archivo" accept=".pdf, .doc, .docx">-->
                    </td>
                </tr>
                <tr>
                    <td class="text formatohelvetica chico">
                        <p class="text text-center"> Registro de modelo </p>
                    </td>
                    <td class="text formatohelvetica chico">
                        <p class="text text-center"> 1 </p>
                    </td>
                    <td class="text formatohelvetica chico">
                        <p class="text text-center"> 1 </p>
                    </td>
                    <td class="text formatohelvetica chico">
                        <p class="text text-center"> Informe trimestral </p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="row" style="margin-top: 2rem;">
            <table id="tabla-institucion" class="tabla-informe">
                <tbody>
                <tr>
                    <td class=" text formatohelvetica chico">
                        <p class="text">Observaciones:</p>
                        <!--    <p class="text" style="line-height: 1.5; text-align: justify;">Se logró el registro del modelo ante derechos de autor, aunque no era una meta planeada ya que los tiempos en ocasiones se postergan, en esta ocasión se cumplió con la actividad.
                            Se participó en el concurso de InnovaTECNM 2023 fase regional
                        </p>    -->
                        <textarea class="form-control" rows="4" cols="12"></textarea>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="row" style="margin-top: 2rem;">
            <table id="tabla-institucion" class="tabla-informe">
                <tbody>
                <tr>
                    <td class=" text formatohelvetica chico">
                        <p class="text">Impacto del proyecto:</p>
                        <p class="text" style="line-height: 1.5; text-align: justify;">Las TICS han cambiado la forma en que el ser humano se comunica y se relaciona. La violencia también está cambiando en relación con los nuevos medios de comunicación, la violencia sexual se ha trasladado al mundo virtual, y el ciberacoso, el amor amenazante, el grooming, el doxing, la violencia de pareja o expareja, la humillación, entre otros. Aunque existen leyes que se aplican como la ley Olimpia aún no se encuentran mecanismos certeros de cómo se puede erradicar la violencia. Por tal motivo, el siguiente trabajo tiene como objetivo realizar un análisis de información que se comparte en Tinder entre la comunidad universitaria del Tecnológico de Estudios Superiores de Valle de Bravo, para determinar si existen elementos para predecir que algún perfil de Tinder tenga entre sus características una personalidad violenta y prevenir a los usuarios. Se pretende un desarrollo con enfoque cuantitativo en el que se categorizan variables para determinar la relación directa entre la violencia sexual digital y los factores que la impulsan. Se contempla un impacto local, regional y estatal ya que las redes sociales tienen un amplio alcance.
                        </p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

<style>
    .formatohelvetica{
        font-family: 'Helvetica', sans-serif;
        font-weight: bold;
    }
    .grande{
        font-size: 1.2rem;
    }
    .chico{
        font-size: 1.1rem;
    }

    .tabla-informe {
        border: 2px solid black; /* Ancho y color del borde de la tabla */
        border-spacing: 10px; /* Espacio entre celdas */
        width: 100%;
        border-collapse: collapse; /* Fusionar bordes de celda */
        overflow-x: auto; /* Permitir desplazamiento horizontal cuando el contenido es más ancho que la tabla */
    }
    .tabla-informe th, .tabla-informe td {
        white-space: pre-line; /* Respetar saltos de línea */
        border: 2px solid black; /* Color del borde de las celdas */
        padding: 10px; /* Espaciado interno de celda */
        background-color: white; /* Color de fondo de las celdas */
        color: black; /* Color del texto en celdas */
    }
    .tabla-informe th {
        font-weight: bold; /* Texto en negrita en encabezados */
        background-color: #d3d3d3;
    }
    .tabla-informe td {
        font-weight: bold;
    }
</style>
