<?php

namespace App\Http\Controllers;

use App\Models\OxygenStock;
use Illuminate\Http\Request;

class OxygenStockController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            // Only 'penerima' and 'superadmin' can manage stocks
            if (!in_array(auth()->user()->role, ['penerima', 'superadmin'])) {
                return redirect()->route('oxygen.index')->with('error', 'Akses ditolak.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $stocks = OxygenStock::all();
        return view('stocks.index', compact('stocks'));
    }

    public function update(Request $request, OxygenStock $stock)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0',
        ]);

        $stock->update($validated);

        return back()->with('success', "Stok {$stock->name} berhasil diperbarui.");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
        ]);

        OxygenStock::create($validated);

        return back()->with('success', 'Jenis stok baru berhasil ditambahkan.');
    }
}
