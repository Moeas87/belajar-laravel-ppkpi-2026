<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function greeting()
    {
        return view ('greeting');
    }

    public function penjumlahan()
    {
        $jumlah = 0;
        return view('penjumlahan', compact('jumlah'));
    }

    public function actionPenjumlahan(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;

        $jumlah = $angka1 + $angka2;

        return view('penjumlahan', compact('jumlah'));
    }

     public function pengurangan()
    {
        $kurang = 0;
        return view('pengurangan', compact('kurang'));
    }

    public function actionPengurangan(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;

        $kurang = $angka1 - $angka2;

        return view('pengurangan', compact('kurang'));
    }

    public function perkalian()
    {
        $hasil = 0;
        return view('perkalian', compact('hasil'));
    }

    public function actionPerkalian(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;

        $hasil = $angka1 * $angka2;

        return view('perkalian', compact('hasil'));
    }

    public function pembagian()
    {
        $hasil = 0;
        return view('pembagian', compact('hasil'));
    }

    public function actionPembagian(Request $request)
    {
        $angka1 = $request->angka1;
        $angka2 = $request->angka2;

        $hasil = $angka1 / $angka2;

        return view('pembagian', compact('hasil'));
    }

}
