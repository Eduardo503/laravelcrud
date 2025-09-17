@extends('empleados.layout')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Mostrar Empleado</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{route('empleados.index') }}"> Regresar</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Nombre:</strong>
                {{ $empleado->name }}
            </div> 
            <div class="form-group">
                <strong>Apellido:</strong>
                {{ $empleado->surname }}
            </div>
            <div class="form-group">
                <strong>Fecha de Nacimiento:</strong>
                {{ $empleado->datebirth }}
            </div>
            <div class="form-group">
                <strong>Género:</strong>
                {{ $empleado->gender }}
            </div>
            <div class="form-group">
                <strong>Departamento:</strong>
                {{ $empleado->department }}
            </div>
        </div>
    </div>
@endsection