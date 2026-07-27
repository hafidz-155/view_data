<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\Sheet;

class SheetController extends Controller
{
    // Halaman Utama Dashboard
    public function index()
    {
        $sheets = Sheet::where('is_active', true)->get();
        return view('sheet', compact('sheets'));
    }

    // API Penarik Data Google Sheet
    public function getData(Request $request)
    {
        $gid = (string) $request->query('gid', '0');

        // Gunakan Cache selama 60 detik per GID agar tidak membombardir API Google
        $cacheKey = "google_sheet_data_gid_{$gid}";

        try {
            $responseArray = Cache::remember($cacheKey, 60, function () use ($gid) {
                
                // Ambil ID dari .env / config Laravel
                $spreadsheetId = config('services.google.sheet_id', env('GOOGLE_SPREADSHEET_ID')); 
                if (str_contains($spreadsheetId, '/d/')) {
                    preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $spreadsheetId, $matches);
                    $spreadsheetId = $matches[1] ?? $spreadsheetId;
                }

                // Ambil data format CSV murni
                $url = "https://docs.google.com/spreadsheets/d/{$spreadsheetId}/export?format=csv&gid={$gid}";

                // Menggunakan Laravel HTTP Client dengan Timeout 10 detik
                $response = Http::timeout(10)->get($url);

                if ($response->failed()) {
                    throw new \Exception("Gagal mengambil data dari Google Sheets. Status: " . $response->status());
                }

                $csvData = $response->body();

                // Parse baris CSV ke Array
                $lines = explode("\n", str_replace("\r", "", $csvData));
                $rawRows = [];
                foreach ($lines as $line) {
                    if (trim($line) !== '') {
                        $rawRows[] = str_getcsv($line);
                    }
                }

                if (empty($rawRows)) {
                    return [
                        'status'     => 'success',
                        'header'     => [],
                        'data'       => [],
                        'total'      => 0,
                        'updated_at' => date('H:i')
                    ];
                }

                // =========================================================
                // 1. Ambil Setting dari DB Admin
                // =========================================================
                $sheetDb = Sheet::where('gid', $gid)->first();

                // Default Baris 3 Excel -> Index Array 2
                $headerRowInput = 3;
                if ($sheetDb && !is_null($sheetDb->header_row)) {
                    $headerRowInput = (int) $sheetDb->header_row;
                }
                $headerRowIndex = max(0, $headerRowInput - 1);

                // Default Kolom B Excel -> Index Array 1
                $startColIndex = 1; 
                if ($sheetDb && !is_null($sheetDb->start_col)) {
                    $colVal = trim((string)$sheetDb->start_col);
                    if (is_numeric($colVal)) {
                        $startColIndex = (int) $colVal;
                    } else {
                        $char = strtoupper(substr($colVal, 0, 1));
                        $startColIndex = max(0, ord($char) - ord('A'));
                    }
                }

                // =========================================================
                // 2. Ambil Judul Kolom (Header) & Cari Indeks Kolom Tanggal
                // =========================================================
                $headers = [];
                $validColIndices = [];
                $dateColIndex = -1; // Menyimpan indeks kolom yang berisi tanggal

                $headerCells = $rawRows[$headerRowIndex] ?? [];
                $maxCols = count($headerCells);

                for ($cIdx = $startColIndex; $cIdx < $maxCols; $cIdx++) {
                    $cellVal = trim((string)($headerCells[$cIdx] ?? ''));

                    if ($cellVal !== '') {
                        $upperHeader = strtoupper($cellVal);
                        $headers[] = $upperHeader;
                        $validColIndices[] = $cIdx;

                        // Deteksi jika kolom ini adalah kolom TANGGAL
                        if ($dateColIndex === -1 && str_contains($upperHeader, 'TANGGAL')) {
                            $dateColIndex = $cIdx;
                        }
                    } else {
                        $hasContent = false;
                        for ($r = $headerRowIndex + 1; $r < min(count($rawRows), 30); $r++) {
                            $v = trim((string)($rawRows[$r][$cIdx] ?? ''));
                            if ($v !== '') { $hasContent = true; break; }
                        }
                        if ($hasContent) {
                            $headers[] = 'KOLOM ' . (count($headers) + 1);
                            $validColIndices[] = $cIdx;
                        }
                    }
                }

                // Fallback: Jika header tidak secara eksplisit bernama "TANGGAL", gunakan kolom ke-2 dari data
                if ($dateColIndex === -1 && isset($validColIndices[2])) {
                    $dateColIndex = $validColIndices[2];
                }

                // =========================================================
                // 3. Ekstrak & Filter Data Berdasarkan Tanggal
                // =========================================================
                $rows = [];

                foreach ($rawRows as $rIdx => $row) {
                    // Abaikan baris header dan baris judul di atasnya
                    if ($rIdx <= $headerRowIndex) continue;

                    $valColB = trim((string)($row[1] ?? ''));
                    $valColC = trim((string)($row[2] ?? ''));

                    // 1. Abaikan baris petunjuk angka merah (1, 2, 3, 4, 5, dst.)
                    if (ctype_digit($valColB) && ctype_digit($valColC) && (int)$valColC === (int)$valColB + 1) {
                        continue;
                    }

                    // 2. Abaikan baris instruksi/catatan
                    $colBUpper = strtoupper($valColB);
                    if (
                        str_contains($colBUpper, 'PENGETIKAN TANGGAL') || 
                        str_contains($colBUpper, 'TANGGAL/BULAN/TAHUN') ||
                        str_contains($colBUpper, 'BUKU SURAT')
                    ) {
                        continue;
                    }

                    // 3. CEK KELAYAKAN BERDASARKAN TANGGAL
                    $dateVal = trim((string)($row[$dateColIndex] ?? ''));

                    // Baris hanya dianggap valid jika kolom Tanggal ADA ISINYA, bukan '-', dan bukan '–'
                    if ($dateVal === '' || $dateVal === '-' || $dateVal === '–') {
                        continue;
                    }

                    // Ambil semua isi kolom yang valid
                    $rowData = [];
                    foreach ($validColIndices as $cIdx) {
                        $rowData[] = trim((string)($row[$cIdx] ?? ''));
                    }

                    $rows[] = $rowData;
                }

                // =========================================================
                // 4. Balik Urutan Data (Terbaru ke Atas)
                // =========================================================
                $rows = array_reverse($rows);

                return [
                    'status'     => 'success',
                    'header'     => array_values($headers),
                    'data'       => $rows,
                    'total'      => count($rows),
                    'updated_at' => date('H:i')
                ];
            });

            return response()->json($responseArray);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}