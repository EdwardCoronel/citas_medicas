@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Editar Consultorio: {{$consultorios->nombre}}</h1>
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

                    <form action="{{url('/admin/consultorios',$consultorios->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Nombres</label>
                                    <input type="text" value="{{$consultorios->nombre}}" name="nombre" class="form-control" >
                                    @error('nombre')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Ubicacion</label>
                                    <input type="text" value="{{$consultorios->ubicacion}}" name="ubicacion" class="form-control" >
                                    @error('ubicacion')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Capacidad</label>
                                    <input type="number" value="{{$consultorios->capacidad}}" name="capacidad" class="form-control" >
                                    @error('capacidad')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form group">
                                    <label for="">Telefono</label>
                                    <input type="number" value="{{$consultorios->telefono}}" name="telefono" class="form-control" >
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
                                    <input type="text" value="{{$consultorios->especialidad}}" name="especialidad" class="form-control" >
                                    @error('especialidad')
                                    <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="estado">Estado</label>
                                    <select name="estado" class="form-control" >
                                        <option value="Activo" {{ $consultorios->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                                        <option value="Inactivo" {{ $consultorios->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                    </select>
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
                                <button type="submit" class="btn btn-primary">Editar Consultorio</button>

                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </di>


@endsection
