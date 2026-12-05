<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index($level)
    {
        $levels = [
            'sd' => 'Sekolah Dasar',
            'smp' => 'Sekolah Menengah Pertama',
            'sma' => 'Sekolah Menengah Atas',
            'smk' => 'Sekolah Menengah Kejuruan',
            'universitas' => 'Universitas',
        ];

        abort_unless(isset($levels[$level]), 404);

        return view('pendidikan.index', [
            'level' => $level,
            'levelName' => $levels[$level],
        ]);
    }


    public function show($level, $school)
    {
        $levels = [
            'sd' => 'Sekolah Dasar',
            'smp' => 'Sekolah Menengah Pertama',
            'sma' => 'Sekolah Menengah Atas',
            'smk' => 'Sekolah Menengah Kejuruan',
            'universitas' => 'Universitas',
        ];

        abort_unless(isset($levels[$level]), 404);

        return view('pendidikan.show', [
            'level' => $level,
            'levelName' => $levels[$level],
            'school' => $school,
        ]);
    }
}