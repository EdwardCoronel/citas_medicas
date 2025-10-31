@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Registro de Nuevo Consultorio</h1>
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

                    <form action="{{url('admin/consultorios',$consultorio->id)}}" method="POST">
                        @csrf
                        @method('DELETE')

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label>
                                    <input type="text" value="{{$consultorio->nombre}}" name="nombre" class="form-control" disabled>
                                    @error('nombre')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Ubicacion</label>
                                    <input type="text" value="{{$consultorio->ubicacion}}" name="ubicacion" class="form-control" disabled>
                                    @error('ubicacion')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Capacidad</label>
                                    <input type="number" value="{{$consultorio->capacidad}}" name="capacidad" class="form-control" disabled>
                                    @error('capacidad')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Telefono</label>
                                    <input type="number" value="{{$consultorio->telefono}}" name="telefono" class="form-control" disabled>
                                    @error('telefono')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form group">
                                    <label for="">Especialidad</label>
                                    <input type="text" value="{{$consultorio->especialidad}}" name="especialidad" class="form-control" disabled>
                                    @error('especialidad')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="estado">Estado</label>
                                    <input type="text" value="{{$consultorio->estado}}" name="estado" class="form-control" disabled>
                                    @error('estado')
                                    <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>



                        </div>

                        <br>

                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{url('admin/consultorios')}}" class="btn btn-secondary">Volver</a>
                                <button type="submit" class="btn btn-primary">Eliminar Consultorio</button>

                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </di>


@endsection
