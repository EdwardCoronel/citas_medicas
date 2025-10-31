@extends('layouts.admin')
@section('content')
    <br>
    <div class="row">
        <h1>Eliminar Secretaria:  {{$secretaria->nombres}}</h1>
        <br>
    </div>
    <hr>
    <di class="row">

        <div class="col-md-12">
            <div class="card card-danger">
                <div class="card-header ">
                    <h3 class="card-title">¿Estas seguro de eliminar?</h3>
                </div>

                <div class="card-body">

                    <form action="{{url('/admin/secretarias',$secretaria->id)}}" method="POST">
                        @csrf
                        @method('delete')


                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label>
                                    <input type="text" value="{{value($secretaria->nombres)}}" name="nombres" class="form-control" disabled>
                                    @error('nombres')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Apellidos</label>
                                    <input type="text" value="{{value($secretaria->apellidos)}}" name="apellidos" class="form-control" disabled>
                                    @error('apellidos')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">DNI</label>
                                    <input type="text" value="{{value($secretaria->dni)}}" name="dni" class="form-control" disabled>
                                    @error('dni')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Celular</label>
                                    <input type="text" value="{{value($secretaria->celular)}}" name="celular" class="form-control" disabled>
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
                                    <label for="">Fecha de Nacimiento</label>
                                    <input type="date" value="{{value($secretaria->fecha_nacimiento)}}" name="fecha_nacimiento" class="form-control" disabled>
                                    @error('fecha_nacimiento')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="form group">
                                    <label for="">Direccion</label>
                                    <input type="address" value="{{value($secretaria->direccion)}}" name="direccion" class="form-control" disabled>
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
                                    <label for="">Email</label>
                                    <input type="email" value="{{value($secretaria->user->email)}}" name="email" class="form-control" required>
                                    @error('email')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{url('admin/secretarias')}}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-danger">Eliminar Secretaria</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </di>


@endsection
