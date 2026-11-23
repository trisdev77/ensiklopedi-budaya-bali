<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class TrisnaController extends Controller
{
    public function index(): View
    {
        return view('profiles.trisna', [
            'profile' => [
                'name' => 'Ni Nyoman Trisnayanti',
                'initial' => 'T',
                'description' => 'Halaman biodata Trisna.',
                'details' => $this->emptyDetails(),
            ],
        ]);
    }

    private function emptyDetails(): array
    {
        return [
            'Tempat, tanggal lahir' => 'Belum diisi',
            'Jenis kelamin' => 'Belum diisi',
            'Alamat' => 'Belum diisi',
            'Pendidikan' => 'Belum diisi',
            'Hobi' => 'Belum diisi',
        ];
    }
}