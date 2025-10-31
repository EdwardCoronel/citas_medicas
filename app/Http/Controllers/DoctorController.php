<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpParser\Comment\Doc;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctores = Doctor::with('user')->get();
        return view('admin.doctores.index',compact('doctores'));
    }

    public function create()
    {
        return view('admin.doctores.create');
    }


    public function store(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);
        //
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'licencia_medica' => 'required|unique:doctors',
            'especialidad' => 'required',
            'email' => 'required|max:250|unique:users',
            'password' => 'required|max:250|confirmed',
        ]);
        //Insertar a la tabla Users

        $usuario = new User();
        $usuario->name = $request->nombres;
        $usuario->email = $request->email;
        $usuario->password = Hash::make($request->password);
        $usuario->save();


        $doctor = new Doctor();
        $doctor->user_id=$usuario->id;
        $doctor->nombres = $request->nombres;
        $doctor->apellidos = $request->apellidos;
        $doctor->telefono = $request->telefono;
        $doctor->licencia_medica = $request->licencia_medica;
        $doctor->especialidad = $request->especialidad;
        $doctor->save();


        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Doctor registrado')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $doctores = Doctor::with('user')->findOrFail($id);
        return view('admin.doctores.show',compact('doctores'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $doctores=Doctor::with('user')->findOrFail($id);
        return view('admin.doctores.edit',compact('doctores'));
    }


    public function update(Request $request, $id)
    {
        $doctores = Doctor::find($id);
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'licencia_medica' => 'required|unique:doctors',
            'especialidad' => 'required',
            'email' => 'required|max:250|unique:users,email,'.$doctores->user->id,
            'password' => 'nullable|max:250|confirmed',
        ]);


        $doctores->nombres = $request->nombres;
        $doctores->apellidos = $request->apellidos;
        $doctores->telefono = $request->telefono;
        $doctores->licencia_medica = $request->licencia_medica;
        $doctores->especialidad = $request->especialidad;
        $doctores->save();

        $usuario=User::find($doctores->user->id);

        $usuario->name = $request->nombres;
        $usuario->email = $request->email;
        if($request->filled('password')){
            $usuario->password = Hash::make($request['password']);
        }

        $usuario->save();
        return redirect()->route('admin.secretarias.index')
            ->with('mensaje', 'Se actualizo el usuario correctamente')
            ->with('icono', 'success');


    }
    public function confirmDelete($id){
        $doctores=Doctor::findOrFail($id);
        return view('admin.doctores.delete', compact('doctores'));
    }

    public function destroy($id)
    {
        $doctores=Doctor::find($id);
        $user=$doctores->user;

        $user->delete();
        $doctores->delete();

        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Se elimino correctamente')
            ->with('icono', 'success');    }
}
