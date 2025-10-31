@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Editar Paciente</h1>
        <br>
    </div>
    <hr>
    <di class="row">

        <div class="col-md-12">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Llenar Datos</h3>
                </div>

                <div class="card-body">

                    <form action="{{url('admin/pacientes',$pacientes->id)}}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label><b>*</b>
                                    <input type="text" value="{{$pacientes->nombres}}" name="nombres" class="form-control" required>
                                    @error('nombres')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Apellidos</label><b>*</b>
                                    <input type="text" value="{{$pacientes->apellidos}}" name="apellidos" class="form-control" required>
                                    @error('apellidos')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">DNI</label><b>*</b>
                                    <input type="number" value="{{$pacientes->dni}}" name="dni" class="form-control" required>
                                    @error('dni')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nro Seguro</label><b>*</b>
                                    <input type="text" value="{{$pacientes->nro_seguro}}" name="nro_seguro" class="form-control" required>
                                    @error('nro_seguro')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Fecha de Nacimiento</label><b>*</b>
                                    <input type="date" value="{{$pacientes->fecha_nacimiento}}" name="fecha_nacimiento" class="form-control" required>
                                    @error('fecha_nacimiento')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Genero</label><b>*</b>
                                    <input type="text" value="{{$pacientes->genero}}" name="genero" class="form-control" required>
                                    @error('genero')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Celular</label><b>*</b>
                                    <input type="number" value="{{$pacientes->celular}}" name="celular" class="form-control" required>
                                    @error('celular')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Correo </label><b>*</b>
                                    <input type="email" value="{{$pacientes->correo}}" name="correo" class="form-control" required>
                                    @error('correo')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Direccion </label><b>*</b>
                                    <input type="text" value="{{$pacientes->direccion}}" name="direccion" class="form-control" required>
                                    @error('direccion')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">grupo_sanguineo</label><b>*</b>
                                    <input type="text" value="{{$pacientes->grupo_sanguineo}}" name="grupo_sanguineo" class="form-control" required>
                                    @error('grupo_sanguineo')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">alergias</label><b>*</b>
                                    <input type="text" value="{{$pacientes->alergias}}" name="alergias" class="form-control" required>
                                    @error('alergias')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">contacto_emergencia </label><b>*</b>
                                    <input type="number" value="{{$pacientes->contacto_emergencia}}" name="contacto_emergencia" class="form-control" required>
                                    @error('contacto_emergencia')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form group">
                                    <label for="">observaciones </label>
                                    <input type="text" value="{{$pacientes->observaciones}}" name="observaciones" class="form-control" required>
                                    @error('observaciones')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>


                        </div>


                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{url('admin/pacientes')}}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Editar Paciente</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </di>


@endsection
