@extends('layouts.template')

@section('template_title')
    Roles
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Roles') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">

                        <form>
                            <div class="form-row mt-3">

                            </div>

                            <div class="form-row mt-3">
                                <div class="col">
                                    <label for="descripcion_r">Descripcion</label>
                                    <textarea id="descripcion_r" name="descripcion_r" class="form-control">
                                        </textarea>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

