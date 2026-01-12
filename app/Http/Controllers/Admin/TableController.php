<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorSVG;

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Table::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tables = $query->orderBy('table_number')->get();

        // Stats
        $totalTables = Table::count();
        $availableTables = Table::where('status', 'kosong')->count();
        $occupiedTables = Table::where('status', 'terisi')->count();

        return view('admin.tables.index', compact('tables', 'totalTables', 'availableTables', 'occupiedTables'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tables.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|unique:tables,table_number|max:10',
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'required|in:kosong,reserved',
        ]);

        // Generate barcode
        $barcode = 'TABLE-' . strtoupper($validated['table_number']) . '-' . time();

        Table::create([
            'table_number' => $validated['table_number'],
            'barcode' => $barcode,
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|max:10|unique:tables,table_number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'required|in:kosong,terisi,reserved',
        ]);

        // Regenerate barcode if table number changed
        if ($table->table_number != $validated['table_number']) {
            $validated['barcode'] = 'TABLE-' . strtoupper($validated['table_number']) . '-' . time();
        }

        $table->update($validated);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Table $table)
    {
        // Check if table has orders
        if ($table->orders()->count() > 0) {
            return redirect()->route('admin.tables.index')
                ->with('error', 'Tidak dapat menghapus meja yang memiliki riwayat pesanan!');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus!');
    }

    /**
     * Print barcode for a specific table.
     */
    public function printBarcode(Table $table)
    {
        $generator = new BarcodeGeneratorSVG();
        $barcodeSvg = $generator->getBarcode($table->barcode, $generator::TYPE_CODE_128);

        return view('admin.tables.print-barcode', compact('table', 'barcodeSvg'));
    }

    /**
     * Print all table barcodes.
     */
    public function printAllBarcodes()
    {
        $tables = Table::orderBy('table_number')->get();
        $generator = new BarcodeGeneratorSVG();

        $barcodes = [];
        foreach ($tables as $table) {
            $barcodes[$table->id] = $generator->getBarcode($table->barcode, $generator::TYPE_CODE_128);
        }

        return view('admin.tables.print-all-barcodes', compact('tables', 'barcodes'));
    }
}
