<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableAccessController extends Controller
{
    /**
     * Validate table access via QR code barcode
     */
    public function validateTable($barcode)
    {
        // Find table by barcode
        $table = Table::where('barcode', $barcode)->first();

        // Check if table exists
        if (!$table) {
            return redirect()->route('table.unavailable')
                ->with('error', 'Kode QR tidak valid. Silakan hubungi staff.');
        }

        // Check table status - only allow 'kosong'
        if ($table->status !== 'kosong') {
            return redirect()->route('table.unavailable')
                ->with('table_status', $table->status)
                ->with('table_number', $table->table_number);
        }

        // Update table status to 'terisi'
        $table->update(['status' => 'terisi']);

        // Generate unique secure token for this session
        $sessionToken = bin2hex(random_bytes(32)); // 64 character random token
        
        // Update table with new session token
        $table->update([
            'status' => 'terisi',
            'current_session_token' => $sessionToken,
            'session_started_at' => now()
        ]);
        
        // Clear any previous session data
        session()->flush();
        
        // Store table information in NEW session with token
        session([
            'table_id' => $table->id,
            'table_number' => $table->table_number,
            'table_barcode' => $table->barcode,
            'table_capacity' => $table->capacity,
            'table_access_time' => now()->toDateTimeString(),
            'table_session_token' => $sessionToken
        ]);

        // Redirect to menu catalog with token in URL
        return redirect()->route('customer.menu.index', ['token' => $sessionToken])
            ->with('success', 'Selamat datang di Meja ' . $table->table_number . '!');
    }

    /**
     * Clear table session (for testing or when customer leaves)
     */
    public function clearSession()
    {
        // Get table ID before clearing session
        $tableId = session('table_id');
        
        // Update table status back to 'kosong' and clear token if table exists
        if ($tableId) {
            $table = Table::find($tableId);
            if ($table) {
                $table->update([
                    'status' => 'kosong',
                    'current_session_token' => null,
                    'session_started_at' => null
                ]);
            }
        }
        
        session()->forget(['table_id', 'table_number', 'table_barcode', 'table_capacity', 'table_access_time', 'table_session_token']);
        
        return redirect()->route('table.unavailable')
            ->with('success', 'Session meja telah dihapus. Silakan scan QR Code untuk memulai.');
    }
}
