<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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
     * Toggle table status between kosong and terisi.
     */
    public function toggleStatus(Table $table)
    {
        // Toggle between kosong and terisi only
        $newStatus = $table->status === 'kosong' ? 'terisi' : 'kosong';
        
        $table->update(['status' => $newStatus]);

        $statusText = $newStatus === 'kosong' ? 'Kosong' : 'Terisi';
        
        return redirect()->route('admin.tables.index')
            ->with('success', "Status meja {$table->table_number} berhasil diubah menjadi {$statusText}!");
    }

    /**
     * Print QR Code for a specific table.
     */
    public function printBarcode(Table $table)
    {
        // Generate QR Code URL
        $qrCodeUrl = route('table.access', ['barcode' => $table->barcode]);
        
        // Generate QR Code SVG
        $qrCodeSvg = QrCode::size(300)
            ->style('round')
            ->eye('circle')
            ->margin(2)
            ->generate($qrCodeUrl);

        return view('admin.tables.print-barcode', compact('table', 'qrCodeSvg', 'qrCodeUrl'));
    }

    /**
     * Print all table QR Codes.
     */
    public function printAllBarcodes()
    {
        $tables = Table::orderBy('table_number')->get();

        $qrCodes = [];
        foreach ($tables as $table) {
            $qrCodeUrl = route('table.access', ['barcode' => $table->barcode]);
            $qrCodes[$table->id] = QrCode::size(200)
                ->style('round')
                ->eye('circle')
                ->margin(1)
                ->generate($qrCodeUrl);
        }

        return view('admin.tables.print-all-barcodes', compact('tables', 'qrCodes'));
    }
}
