<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SheetController extends Controller
{
    public function index(Request $request)
    {
        try {
            // 1. Ambil Spreadsheet ID dari Query / .env
            $rawInput = $request->query('sheet_url') ?? env('GOOGLE_SPREADSHEET_ID');

            if (!$rawInput) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Link atau ID Spreadsheet belum diatur!'
                ], 400);
            }

            $spreadsheetId = $rawInput;
            if (preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $rawInput, $matches)) {
                $spreadsheetId = $matches[1];
            }

            // ⚠️ SESUAIKAN DAFTAR TAB SHEET & GID KAMU DI SINI
            // Format: 'Nama Tampilan Tab' => 'Angka GID di URL Google Sheet'
            $sheets = [
                'Sheet 1' => '187026932',          // Ganti dengan GID tab ke-1 kamu
                'Sheet 2' => '1154651110',  // Ganti dengan GID tab ke-2 kamu
                'Sheet 3' => '1890870797',  // Ganti dengan GID tab ke-3 kamu
            ];

            // Menentukan Sheet Aktif
            $activeSheetName = $request->query('sheet_name', array_key_first($sheets));
            $activeGid = $sheets[$activeSheetName] ?? reset($sheets);

            // 2. Export CSV Langsung Menggunakan GID
            $csvUrl = "https://docs.google.com/spreadsheets/d/{$spreadsheetId}/export?format=csv&gid={$activeGid}";

            $response = Http::withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache'
            ])->get($csvUrl);

            if ($response->failed()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal mengambil data dari Google Sheets. Pastikan Spreadsheet diset Akses Publik (Anyone with the link).'
                ], 500);
            }

            // 3. Parsing Data CSV
            $lines = explode("\n", trim($response->body()));
            $rows = array_map(function($line) {
                return str_getcsv($line, ",", '"');
            }, $lines);

            // Melompati Baris Judul Besar / Baris Kosong di Atas Tabel (jika ada)
            while (!empty($rows) && count(array_filter($rows[0])) < 2) {
                array_shift($rows);
            }

            if (empty($rows)) {
                $header = [];
                $formattedData = [];
            } else {
                // Ambil baris pertama yang valid sebagai Header Mentah
                $rawHeader = array_shift($rows);

                // Hitung kolom maksimal dari seluruh isi baris agar TIDAK ADA KOLOM TERPOTONG
                $maxCols = count($rawHeader);
                foreach ($rows as $r) {
                    if (count($r) > $maxCols) {
                        $maxCols = count($r);
                    }
                }

                // Generasi Header yang Pasti Lengkap
                $header = [];
                for ($i = 0; $i < $maxCols; $i++) {
                    $colName = isset($rawHeader[$i]) ? trim($rawHeader[$i]) : '';
                    $header[] = $colName !== '' ? $colName : "Kolom " . ($i + 1);
                }

                // Menyusun Data Berdasarkan Header Lengkap
                $formattedData = [];
                foreach ($rows as $row) {
                    if (empty(array_filter($row))) continue; // Buang baris kosong murni

                    $rowData = [];
                    foreach ($header as $index => $colName) {
                        $rowData[$colName] = isset($row[$index]) ? trim($row[$index]) : '';
                    }
                    $formattedData[] = $rowData;
                }
            }

            $sheetList = array_keys($sheets);

            // Response JSON untuk AJAX Fetch Frontend
            if ($request->ajax() || $request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'success',
                    'sheets' => $sheetList,
                    'active_sheet' => $activeSheetName,
                    'header' => $header,
                    'data' => $formattedData,
                    'total' => count($formattedData),
                    'updated_at' => date('H:i:s')
                ]);
            }

            return view('sheet', compact('sheetList', 'activeSheetName'));

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses data: ' . $e->getMessage()
            ], 500);
        }
    }
}