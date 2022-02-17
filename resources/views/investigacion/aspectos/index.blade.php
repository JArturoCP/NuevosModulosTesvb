@extends('layouts.template')
@section('template_title')
    Aspectos
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Aspectos') }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-row mt-3">
                            <div class="col">
                                <label for="descripcion_i">Descripcion</label>
                                <textarea id="descripcion_a" name="descripcion_a" class="form-control">
                                    </textarea>
                            </div>

                        </div>
                        <div class="form-row mt-3">
                            <input type="submit" class="btn btn-success" value="Guardar">
                        </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
@endsection

