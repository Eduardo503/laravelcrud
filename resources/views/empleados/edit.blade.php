@extends('empleados.layout')

@section('content')

<div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Modificar Empleado</h2>
            </div>

            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('empleados.index') }}"> Back</a>
            </div>
        </div>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Alerta!</strong>Hay algún problema con su ingreso.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('empleados.update',$empleado->id) }}" method="POST">
    @csrf
    @method('PUT') 

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Nombre:</strong>
                <input type="text" name="name" value="{{ $empleado->name }}" 
                class="form-control" placeholder="Nombre">
            </div> 
            <div class="form-group">
                <strong>Apellido:</strong>
                <input type="text" name="surname" value="{{ $empleado->surname }}"
                class="form-control" placeholder="Apellido">
            </div>
            <div class="form-group">
                <strong>Fecha de Nacimiento:</strong>
                <input type="date" name="datebirth" value="{{ $empleado->datebirth }}" 
                class="form-control">
            </div>
            <div class="form-group">
                <strong>Género:</strong>
                <input type="text" name="gender" value="{{ $empleado->gender }}" 
                class="form-control" placeholder="Género">
            </div>
            <div class="form-group">
                <strong>Departamento:</strong>
                <input type="text" name="department" value="{{ $empleado->department }}" class="form-control" placeholder="Departamento">
            </div>

        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 text-center">

            <button type="submit" class="btn btn-primary">Enviar</button>

        </div>
    </div>
</form>
@endsection