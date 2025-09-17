@extends('empleados.layout')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>CRUD Laravel</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-success" href="{{route('empleados.create') }}"> Agregar un Nuevo Empleado</a>
        </div>
    </div>
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success">
    <p>{{ $message }}</p>
</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Fecha de Nacimiento</th>
        <th>Género</th>
        <th>Departamento</th>
        <th width="280px">Acción</th>
    </tr>
    @foreach ($empleados as $empleado)
    <tr>
        <td>{{ $empleado->name }}</td>
        <td>{{ $empleado->surname }}</td>
        <td>{{ $empleado->datebirth }}</td>
        <td>{{ $empleado->gender }}</td>
        <td>{{ $empleado->department }}</td>
        <td>
            <form action="{{route('empleados.destroy',$empleado->id) }}" method="POST">

                <a class="btn btn-info" href="{{route('empleados.show',$empleado->id) }}">Mostrar</a>

                <a class="btn btn-primary" href="{{route('empleados.edit',$empleado->id) }}">Modificar</a>

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection