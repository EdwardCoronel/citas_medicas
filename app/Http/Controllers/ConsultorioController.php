<?php

namespace App\Http\Controllers;

use App\Models\Consultorio;
use Illuminate\Http\Request;

class ConsultorioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $consultorios = Consultorio::all();
        return view('admin.consultorios.index', compact('consultorios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.consultorios.create');
    }


    public function store(Request $request)
    {
        $request->validate([
             'nombre' => 'required|max:250',
             'ubicacion' => 'required|max:250',
             'capacidad' => 'required|max:250',
             'telefono' => 'required|max:250',
             'especialidad' => 'required|max:250',
             'estado' => 'required|max:250',

         ]);

        Consultorio::create($request->all());
         return redirect()->route('admin.consultorios.index')
             ->with('mensaje', 'Consultorio registrado')
             ->with('icono', 'success');

        /*$consultorio = request()->all();
        return response()->json($consultorio);*/

    }

    /**
     * Display the specified resource.
     */
    public function show(Consultorio $consultorio,$id)
    {
        $consultorios=Consultorio::findOrFail($id);
        return view('admin.consultorios.show', compact('consultorios'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $consultorios=Consultorio::findOrFail($id);

        return view('admin.consultorios.edit', compact('consultorios'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $consultorios=Consultorio::find($id);

        $request->validate([
            'nombre' => 'required|max:250',
            'ubicacion' => 'required|max:250',
            'capacidad' => 'required|max:250',
            'telefono' => 'required|max:250',
            'especialidad' => 'required|max:250',
            'estado' => 'required|max:250',
        ]);

        $consultorios->nombre=$request->nombre;
        $consultorios->ubicacion=$request->ubicacion;
        $consultorios->capacidad=$request->capacidad;
        $consultorios->telefono=$request->telefono;
        $consultorios->especialidad=$request->especialidad;
        $consultorios->estado=$request->estado;
        $consultorios->save();

        return redirect()->route('admin.consultorios.index')
            ->with('mensaje', 'Editado Correctamente')
            ->with('icono', 'success');



    }
    public function confirmDelete($id){
        $consultorio=Consultorio::findOrFail($id);
        return view('admin.consultorios.delete', compact('consultorio'));
    }

    public function destroy($id)
    {
        $consultorio=Consultorio::find($id);

        $consultorio->delete();

        return redirect()->route('admin.consultorios.index')
            ->with('mensaje', 'Se elimino correctamente')
            ->with('icono', 'success');    }
}
