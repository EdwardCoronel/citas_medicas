@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Registro de Nueva Paciente</h1>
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

                    <form action="{{url('/admin/pacientes/create')}}" method="POST">
                        @csrf


                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label><b>*</b>
                                    <input type="text" value="{{old('nombres')}}" name="nombres" class="form-control" required>
                                    @error('nombres')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Apellidos</label><b>*</b>
                                    <input type="text" value="{{old('apellidos')}}" name="apellidos" class="form-control" required>
                                    @error('apellidos')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">DNI</label><b>*</b>
                                    <input type="number" value="{{old('dni')}}" name="dni" class="form-control" required>
                                    @error('dni')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nro Seguro</label><b>*</b>
                                    <input type="text" value="{{old('nro_seguro')}}" name="nro_seguro" class="form-control" required>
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
                                    <input type="date" value="{{old('fecha_nacimiento')}}" name="fecha_nacimiento" class="form-control" required>
                                    @error('fecha_nacimiento')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Genero</label><b>*</b>
                                    <input type="text" value="{{old('genero')}}" name="genero" class="form-control" required>
                                    @error('genero')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Celular</label><b>*</b>
                                    <input type="number" value="{{old('celular')}}" name="celular" class="form-control" required>
                                    @error('celular')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Correo </label><b>*</b>
                                    <input type="email" value="{{old('correo')}}" name="correo" class="form-control" required>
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
                                    <input type="text" value="{{old('direccion')}}" name="direccion" class="form-control" required>
                                    @error('direccion')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">grupo_sanguineo</label><b>*</b>
                                    <input type="text" value="{{old('grupo_sanguineo')}}" name="grupo_sanguineo" class="form-control" required>
                                    @error('grupo_sanguineo')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">alergias</label><b>*</b>
                                    <input type="text" value="{{old('alergias')}}" name="alergias" class="form-control" required>
                                    @error('alergias')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">contacto_emergencia </label><b>*</b>
                                    <input type="number" value="{{old('contacto_emergencia')}}" name="contacto_emergencia" class="form-control" required>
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
                                    <input type="text" value="{{old('observaciones')}}" name="observaciones" class="form-control" required>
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
                                <button type="submit" class="btn btn-primary">Registar Paciente</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </di>


@endsection
