@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Editar Informacion de Secretaria</h1>
        <br>
    </div>
    <hr>
    <di class="row">

        <div class="col-md-12">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Editar Datos</h3>
                </div>

                <div class="card-body">

                    <form action="{{url('/admin/secretarias',$secretaria->id)}}" method="POST">
                        @csrf
                        @method('PUT')




                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label><b>*</b>
                                    <input type="text" value="{{value($secretaria->nombres)}}" name="nombres" class="form-control" required>
                                    @error('nombres')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Apellidos</label><b>*</b>
                                    <input type="text" value="{{value($secretaria->apellidos)}}" name="apellidos" class="form-control" required>
                                    @error('apellidos')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">DNI</label><b>*</b>
                                    <input type="text" value="{{value($secretaria->dni)}}" name="dni" class="form-control" required>
                                    @error('dni')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Celular</label><b>*</b>
                                    <input type="text" value="{{value($secretaria->celular)}}" name="celular" class="form-control" required>
                                    @error('celular')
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
                                    <input type="date" value="{{value($secretaria->fecha_nacimiento)}}" name="fecha_nacimiento" class="form-control" required>
                                    @error('fecha_nacimiento')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="form group">
                                    <label for="">Direccion</label><b>*</b>
                                    <input type="address" value="{{value($secretaria->direccion)}}" name="direccion" class="form-control" required>
                                    @error('direccion')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Email</label><b>*</b>
                                    <input type="email" value="{{value($secretaria->user->email)}}" name="email" class="form-control" required>
                                    @error('email')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Password</label>
                                    <input type="password" value="{{old('password')}}" name="password" class="form-control">
                                    @error('password')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Password Verification</label>
                                    <input type="password" name="password_confirmation" class="form-control" >
                                    @error('password_confirmation')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{url('admin/secretarias')}}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Editar Secretaria</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </di>


@endsection
