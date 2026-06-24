<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicRecordController extends Controller
{
    public function index()
    {
        // Puxa o registro acadêmico do usuário logado (se houver)
        $record = Auth::user()->academicRecord;

        return view('dashboard', compact('record'));
    }
}