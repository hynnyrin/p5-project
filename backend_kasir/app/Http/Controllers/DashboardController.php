<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
{
    $total_pendapatan = DB::table('transaksi')
        ->select(DB::raw('SUM(CAST(REPLACE(total_harga, "Rp ", "") AS UNSIGNED)) as total'))
        ->first()->total ?? 0;

    $rata_rata_transaksi = DB::table('transaksi')
        ->select(DB::raw('AVG(CAST(REPLACE(total_harga, "Rp ", "") AS UNSIGNED)) as avg'))
        ->first()->avg ?? 0;

    $total_users = DB::table('admin')->count();

    return response()->json([
        'total_pendapatan' => (int)$total_pendapatan,    // ← ANGKA MURNI
        'rata_rata_transaksi' => (int)$rata_rata_transaksi, // ← ANGKA MURNI
        'total_users' => $total_users
    ]);
}
}