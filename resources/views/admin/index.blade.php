@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Panel Principal</h1>
        <br>
    </div>
    <hr>
    <div class="row">

        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{$total_usuarios}}</h3>

                    <p>Usuarios</p>
                </div>
                <div class="icon">
                    <i class="fas fas bi bi-people-fill"></i>
                </div>
                <a href="{{url('admin/usuarios')}}" class="small-box-footer">Mas Informacion <i class="fas fas bi bi-people-fill"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{$total_secretarias}}</h3>

                    <p>Secretarias</p>
                </div>
                <div class="icon">
                    <i class="fas bi bi-file-person"></i>
                </div>
                <a href="{{url('admin/secretarias')}}" class="small-box-footer">Mas Informacion <i class="fas bi bi-file-person"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h3>{{$total_pacientes}}</h3>

                    <p>Pacientes</p>
                </div>
                <div class="icon">
                    <i class="fas bi bi-person-fill-add"></i>
                </div>
                <a href="{{url('admin/pacientes')}}" class="small-box-footer">Mas Informacion <i class="fas bi bi-person-fill-add"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{$total_consultorios}}</h3>

                    <p>Consultorios</p>
                </div>
                <div class="icon">
                    <i class="fas bi bi-building-fill-add"></i>
                </div>
                <a href="{{url('admin/consultorios')}}" class="small-box-footer">Mas Informacion <i class="fas bi bi-building-fill-add"></i></a>
            </div>
        </div>
    </div>

@endsection
