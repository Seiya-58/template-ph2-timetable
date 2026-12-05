<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class TimetableController extends Controller
{
    public function index()
    {
        $monday = DB::table('courses')
            ->where('day', 1)
            ->orderBy('period')
            ->orderBy('id')
            ->get(['period', 'name', 'teacher', 'room']);

        $required = DB::table('courses')
            ->where('required', true)
            ->orderBy('code')
            ->get(['name', 'credits']);

        return view('timetable', [
            'monday' => $monday,
            'required' => $required,
        ]);
    }
}
