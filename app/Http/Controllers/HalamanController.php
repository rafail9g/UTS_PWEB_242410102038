<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginSubmit(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username && $password) {
            return redirect()->route('dashboard', ['username' => $username]);
        }

        return back()->with('error', 'Username dan Password harus diisi!');
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username');

        $stats = [
            'total_proyek' => 5,
            'total_matkul' => 75,
            'total_belum' => 69,
        ];

        return view('dashboard', compact('username', 'stats'));
    }

    public function pengelolaan(Request $request)
    {
        $username = $request->query('username');

        $data = [
            ['judul' => 'Sistem Informasi JUal/Beli pupuk&pestisida', 'matakuliah' => 'PBO', 'status' => 'Selesai'],
            ['judul' => 'Aplikasi Booking Tri Gym', 'matakuliah' => 'Basis Data', 'status' => 'Selesai'],
            ['judul' => 'Sistem Informasi Booking Restoran', 'matakuliah' => 'Algoritma', 'status' => 'Selesai'],
            ['judul' => 'Aplikasi WEB JatimPark', 'matakuliah' => 'PWEB', 'status' => 'Perencanaan'],
            ['judul' => 'Aplikasi Taksasi dan Produktivitas Kopi', 'matakuliah' => 'UI/UX', 'status' => 'Proses'],

        ];
        return view('pengelolaan', compact('data', 'username'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username');

        $user = [
            'nama' => $username,
            'email' => ($username) . '@unej.ac.id',
            'nim' => '242410102038',
            'prodi' => 'Teknologi Informasi',
            'universitas' => 'Universitas Jember'
        ];

        return view('profile', compact('user', 'username'));
    }
}
