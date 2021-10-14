@extends('layouts.template')

@section('template_title')
     Subtemas
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Subtemas') }}
                            </span>

                             
                              <button type="button" action="{{route('plan-subtemas.create')}}" data-toggle="modal" data-target="#myModal" class="btn btn-success btn-rounded btn-icon">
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
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                       
                                        
										<th>#</th>
										<th>Unidad</th>
										<th>Subtema</th>

                                        

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($planSubtemas as $planSubtema)
                                        <tr>
                                            
                                            
											<td>{{ $planSubtema->id_subtemas }}</td>
											<td>{{ $planSubtema->id_unidad }}</td>
											<td>{{ $planSubtema->descripcion }}</td>
                                             
                                            <td>
                                                <form action="{{ route('plan-subtemas.destroy',$planSubtema->id_subtemas) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                                <a type="button"  href="{{ route('plan-subtemas.edit',$planSubtema->id_subtemas) }}" class="btn btn-sm btn-success" ><i class="far fa-edit"></i> </a>

                                            </td>
                                        </tr>
                                        
                                    @endforeach
                                </tbody>
                            </table>
                            
                        </div>
                    </div>
                </div>
                {!! $planSubtemas->links() !!}
            </div>
        </div>
    </div>



    @include("plan-subtemas.create")
    @include("plan-subtemas.edit")
    <!--  MODAL AGREGAR-->

     <!--  MODAL EDITAR-->


@endsection
