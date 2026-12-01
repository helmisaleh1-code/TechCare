<?php
namespace App\Http\Controllers;

use App\Models\{Diagnostic, DiagnosticCode};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DiagnosticAdminController extends Controller {
    public function index(Request $request) {
        $status = $request->query('status');
        $query = Diagnostic::latest('id');
        if (is_string($status) && array_key_exists($status, Diagnostic::STATUSES)) {
            $query->where('status', $status);
        }
        return response()->view('admin.diagnostics.index', [
            'diagnostics' => $query->paginate(12)->withQueryString(),
            'statuses' => Diagnostic::STATUSES,
            'stats' => [
                'Total diagnosis' => Diagnostic::count(),
                'Menunggu' => Diagnostic::where('status', 'pending')->count(),
                'Sedang diperiksa' => Diagnostic::where('status', 'reviewing')->count(),
                'Sudah diperiksa' => Diagnostic::where('status', 'reviewed')->count(),
            ],
        ])->header('Cache-Control', 'private, no-store');
    }
    public function issueCode(Request $request) {
        $token = bin2hex(random_bytes(32));
        DiagnosticCode::create([
            'token_hash' => hash('sha256', $token),
            'issued_by' => $request->user()->id,
            'expires_at' => now()->addMinutes(30),
        ]);
        // Plaintext is shown once in the admin session, never in the database or URL.
        return redirect()->route('admin.diagnostics.index')->with('diagnostic_token', $token);
    }
    public function show(Diagnostic $diagnostic) {
        return response()->view('admin.diagnostics.show', [
            'diagnostic' => $diagnostic, 'statuses' => Diagnostic::STATUSES,
        ])->header('Cache-Control', 'private, no-store');
    }
    public function update(Request $request, Diagnostic $diagnostic) {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Diagnostic::STATUSES))],
            'technician_note' => 'nullable|string|max:3000',
        ]);
        $diagnostic->update($data);
        return back()->with('success', 'Status dan catatan teknisi disimpan.');
    }
    public function destroy(Diagnostic $diagnostic) {
        // Keep the consumed code record to prevent reuse; remove the diagnostic payload.
        $diagnostic->delete();
        return redirect()->route('admin.diagnostics.index')->with('success', 'Laporan diagnostik dihapus.');
    }
}
