<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{

    public function index()
    {
        $pacientes=Paciente::all();
        return view('admin.pacientes.index',compact('pacientes'));
    }

    public function create()
    {
        return view('admin.pacientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */



    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|max:250',
            'apellidos' => 'required|max:250',
            'dni' => 'required|max:250|unique:pacientes',
            'nro_seguro' => 'required|max:250|unique:pacientes',
            'fecha_nacimiento' => 'required|max:250',
            'genero' => 'required|max:250',
            'celular' => 'required|max:250',
            'correo' => 'required|max:250|unique:pacientes',
            'direccion' => 'required|max:250',
            'grupo_sanguineo' => 'required|max:250',
            'alergias' => 'required|max:250',
            'contacto_emergencia' => 'required|max:250',
            'observaciones' => 'max:250',

        ]);

        $paciente = new Paciente();
        $paciente->nombres = $request->nombres;
        $paciente->apellidos = $request->apellidos;
        $paciente->dni = $request->dni;
        $paciente->nro_seguro = $request->nro_seguro;
        $paciente->fecha_nacimiento = $request->fecha_nacimiento;
        $paciente->genero = $request->genero;
        $paciente->celular = $request->celular;
        $paciente->correo = $request->correo;
        $paciente->direccion = $request->direccion;
        $paciente->grupo_sanguineo = $request->grupo_sanguineo;
        $paciente->alergias = $request->alergias;
        $paciente->contacto_emergencia = $request->contacto_emergencia;
        $paciente->observaciones = $request->observaciones;

        $paciente->save();

        return redirect()->route('admin.pacientes.index')
            ->with('mensaje', 'Paciente registrado')
            ->with('icono', 'success');
    }


    public function show($id)
    {
        $pacientes = Paciente::findOrFail($id);
        return view('admin.pacientes.show',compact('pacientes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pacientes=Paciente::findOrFail($id);
        return view('admin.pacientes.edit', compact('pacientes'));
        //
    }


    public function update(Request $request, $id)
    {
        $paciente=Paciente::find($id);

        $request->validate([
            'nombres' => 'required|max:250',
            'apellidos' => 'required|max:250',
            'dni' => 'required|max:250|unique:pacientes,dni,'.$paciente->id,
            'nro_seguro' => 'required|max:250|unique:pacientes,nro_seguro,'.$paciente->id,
            'fecha_nacimiento' => 'required|max:250',
            'genero' => 'required|max:250',
            'celular' => 'required|max:250',
            'correo' => 'required|max:250|unique:pacientes,correo,'.$paciente->id,
            'direccion' => 'required|max:250',
            'grupo_sanguineo' => 'required|max:250',
            'alergias' => 'required|max:250',
            'contacto_emergencia' => 'required|max:250',
            'observaciones' => 'max:250',

        ]);
        $paciente->nombres = $request->nombres;
        $paciente->apellidos = $request->apellidos;
        $paciente->dni = $request->dni;
        $paciente->nro_seguro = $request->nro_seguro;
        $paciente->fecha_nacimiento = $request->fecha_nacimiento;
        $paciente->genero = $request->genero;
        $paciente->celular = $request->celular;
        $paciente->correo = $request->correo;
        $paciente->direccion = $request->direccion;
        $paciente->grupo_sanguineo = $request->grupo_sanguineo;
        $paciente->alergias = $request->alergias;
        $paciente->contacto_emergencia = $request->contacto_emergencia;
        $paciente->observaciones = $request->observaciones;

        $paciente->save();

        return redirect()->route('admin.pacientes.index')
            ->with('mensaje', 'Se actualizo el paciente correctamente')
            ->with('icono', 'success');

    }

    public function confirmDelete($id){
        $pacientes=Paciente::findOrFail($id);
        return view('admin.pacientes.delete', compact('pacientes'));
    }

    public function destroy($id){
        Paciente::destroy($id);
        return redirect()->route('admin.pacientes.index')
            ->with('mensaje', 'Se elimino Correctamente el paciente')
            ->with('icono', 'success');
    }
}
