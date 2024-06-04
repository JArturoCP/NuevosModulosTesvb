@extends('layouts.template')

@section("usuarios")
    active
@endsection

@section("content")
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Usuarios</h1>
                    <form method="GET" action="{{ route('usuarios.index') }}" style="display: flex;" id="form-busqueda">
                        <input type="text" name="busqueda" id="buscador" placeholder="Buscar usuario..." value="{{ $busqueda }}" class="form-control" style="margin-right: 10px;">
                        <button type="submit" class="btn btn-primary">Buscar</button>
                    </form>
                    <a href="{{route('usuarios.create')}}" class="btn btn-primary">
                        <i data-toggle="tooltip" data-placement="top" title="Nuevo Usuario" class="fas fa-plus-circle"></i>
                    </a>
                </div>
            </header>
            <div class="w3-container">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                <div class="card-body">
                    <div class="table-responsive" id="tabla-usuarios">
                        @include('usuarios.partials.table', ['usuarios' => $usuarios])
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .pagination {
            display: flex;
            justify-content: center;
            padding-left: 0;
            list-style: none;
            border-radius: 0.25rem;
        }

        .pagination li {
            margin: 0 5px;
        }

        .pagination li a {
            color: #007bff;
            text-decoration: none;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
        }

        .pagination li a:hover {
            background-color: #f8f9fa;
            border-color: #e9ecef;
        }
    </style>

    <script>
        document.getElementById('buscador').addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            fetch(`{{ route('usuarios.index') }}?busqueda=${term}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.text())
                .then(html => {
                    document.getElementById('tabla-usuarios').innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
@endsection
