<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateTableAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if table session exists
        if (!session()->has('table_id') || !session()->has('table_number')) {
            // Redirect to table unavailable page with specific message
            return redirect()->route('table.unavailable')
                ->with('error', 'Silakan scan QR Code pada meja Anda untuk mengakses menu.');
        }

        return $next($request);
    }
}
