<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
            'bac' => 'required',
            'filiere' => 'required',
        ]);


        return redirect()
            ->route('students.create')
            ->with('success', 'Étudiant ajouté avec succès');
    }
}
