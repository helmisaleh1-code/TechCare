<?php
namespace App\Http\Controllers;

use App\Models\{Diagnostic, DiagnosticCode};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DiagnosticIntakeController extends Controller {
    public function store(Request $request) {
        // HTTP is allowed only for local loopback development or automated tests.
        if (!$request->isSecure() && !app()->environment('testing') &&
            !(app()->environment('local') && in_array($request->ip(), ['127.0.0.1', '::1'], true))) {
            return response()->json(['message' => 'HTTPS diperlukan.'], 403);
        }
        if (!$request->isJson()) {
            return response()->json(['message' => 'Gunakan JSON.'], 415);
        }
        if (strlen($request->getContent()) > 32768) {
            return response()->json(['message' => 'Laporan terlalu besar.'], 413);
        }
        $token = $request->bearerToken();
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return response()->json(['message' => 'Kode pemeriksaan tidak valid.'], 401);
        }
        $code = DiagnosticCode::where('token_hash', hash('sha256', $token))
            ->whereNull('used_at')->where('expires_at', '>', now())->first();
        if (!$code) {
            return response()->json(['message' => 'Kode tidak valid, sudah digunakan atau kedaluwarsa.'], 401);
        }
        // Only allow a limited, explicitly approved hardware snapshot; no serial numbers,
        // filenames, usernames, network identifiers, event logs or other personal data.
        $validator = Validator::make($request->all(), [
            'consent' => 'required|accepted',
            'report' => 'required|array:device_model,bios_version,os,architecture,processor,logical_cores,cpu_percent,ram_percent,ram_total_gib,storage_percent,storage_total_gib,battery_percent,battery_plugged,complaint,ai_analysis,analysis_mode',
            'report.device_model' => 'nullable|string|max:150',
            'report.bios_version' => 'nullable|string|max:100',
            'report.os' => 'required|string|max:200',
            'report.architecture' => 'nullable|string|max:40',
            'report.processor' => 'nullable|string|max:200',
            'report.logical_cores' => 'nullable|integer|min:1|max:1024',
            'report.cpu_percent' => 'required|numeric|min:0|max:100',
            'report.ram_percent' => 'required|numeric|min:0|max:100',
            'report.ram_total_gib' => 'nullable|numeric|min:0|max:1000000',
            'report.storage_percent' => 'required|numeric|min:0|max:100',
            'report.storage_total_gib' => 'nullable|numeric|min:0|max:1000000',
            'report.battery_percent' => 'nullable|numeric|min:0|max:100',
            'report.battery_plugged' => 'nullable|boolean',
            'report.complaint' => 'nullable|string|max:1000',
            'report.ai_analysis' => 'nullable|string|max:6000',
            'report.analysis_mode' => 'required|in:ai,manual,unavailable',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'Data tidak valid atau persetujuan belum diberikan.', 'errors' => $validator->errors()], 422);
        }
        $report = $validator->validated()['report'];
        // Conditional update prevents concurrent requests from reusing a code.
        $diagnostic = DB::transaction(function () use ($code, $report) {
            $now = now();
            $used = DiagnosticCode::whereKey($code->id)->whereNull('used_at')
                ->where('expires_at', '>', $now)->update(['used_at' => $now]);
            if ($used !== 1) return null;
            return Diagnostic::create([
                'diagnostic_code' => (string) Str::uuid(),
                'diagnostic_code_id' => $code->id,
                'report' => $report,
                'consented_at' => $now,
                'status' => 'pending',
            ]);
        }, 3);
        if (!$diagnostic) {
            return response()->json(['message' => 'Kode tidak tersedia lagi.'], 409);
        }
        return response()->json(['message' => 'Laporan diterima.', 'diagnostic_code' => $diagnostic->diagnostic_code], 201)
            ->header('Cache-Control', 'no-store');
    }
}
