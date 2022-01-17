@extends('layouts.template')

@section('template_title')
    Plan dias no laborales
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card border-left-primary">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Dias no Laborales') }}
                            </span>
                            <button type="button" action="{{route('plan-dias-no-laborale.create')}}" data-toggle="modal"
                                    data-target="#open_modal_add_e" class="btn btn-success btn-rounded btn-icon">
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
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>Fecha no Laboral</th>
                                    <th>Periodo</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach ($planDiasNoLaborales as $planDiasNoLaborale)
                                    <tr>


                                        <td>{{ $planDiasNoLaborale->id_fecha }}</td>
                                        <td>{{ $planDiasNoLaborale->fecha }}</td>
                                        <td>{{ $planDiasNoLaborale->periodo }}</td>

                                        <td>
                                            <form
                                                action="{{ route('plan-dias-no-laborale.destroy',$planDiasNoLaborale->id_fecha) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('seguro?')"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </form>
                                            <a type="button"
                                               style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                               href="{{ route('plan-dias-no-laborale.edit',$planDiasNoLaborale->id_fecha) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i> </a>

                                        </td>
                                    </tr>

                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
                {!! $planDiasNoLaborales->links() !!}
            </div>
        </div>
    </div>



    @include("plan-dias-no-laborale.create")
    @include("plan-dias-no-laborale.edit")
    <!--  MODAL AGREGAR-->

    <!--  MODAL EDITAR-->

    {{--
       <div class="modal fade" id="editModal" role="dialog">
           <div class="modal-dialog">

               <!-- Modal content-->
               <div class="modal-content">
                   <div class="modal-header">
                       <button type="button" class="close" data-dismiss="modal">&times;</button>
                           <h4 class="modal-title">Agregar Producto Esperado</h4>
                   </div>
                   <div class="modal-body">
                       <section class="content container-fluid">
                           <div class="row">
                               <div class="col-md-12">

                                   @includeif('partials.errors')

                                   <div class="card card-default">

                                       <div class="card-body">
                                           <form method="POST" action="{{ route('plan-productos.update', $planProducto->id_productos) }}"  role="form" enctype="multipart/form-data">
                                           {{ method_field('PATCH') }}
                                               @csrf

                                               @include('plan-producto.form')


                                           </form>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </section>
                   </div>
                   <div class="modal-footer">
                   </div>

               </div>
           </div>
       </div>
       --}}

@endsection
