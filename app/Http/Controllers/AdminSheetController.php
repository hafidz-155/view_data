<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sheet;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminSheetController extends Controller
{
    // ==========================================
    // 🔒 1. OTENTIKASI ADMIN (LOGIN & REGISTER)
    // ==========================================

    public function loginForm()
    {
        return view('admin.login');
    }

    public function loginProcess(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.sheets.index')->with('success', 'Berhasil login!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function registerForm()
    {
        return view('admin.register');
    }

    public function registerProcess(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.login')->with('success', 'Akun admin berhasil dibuat! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }

    // ==========================================
    // 🛠️ 2. KELOLA DATA SHEET (CRUD)
    // ==========================================

    public function index()
    {
        $sheets = Sheet::orderBy('id', 'desc')->get();
        return view('admin.sheets', compact('sheets'));
    }

    // Pembersih Kolom: Mengubah input menjadi indeks 0-based (A=0, B=1, C=2, dst)
    private function parseStartCol($colInput)
    {
        $col = strtoupper(trim((string)$colInput));
        if (preg_match('/[A-Z]/', $col, $matches)) {
            return ord($matches[0]) - ord('A');
        }
        return is_numeric($col) ? max(0, (int)$col) : 1;
    }

    // Pembersih Baris: Mengubah input menjadi indeks 0-based (Baris 3 -> 2)
    private function parseHeaderRow($rowInput)
    {
        $cleanNumber = preg_replace('/[^0-9]/', '', (string)$rowInput);
        $rowNumber = !empty($cleanNumber) ? (int)$cleanNumber : 3;
        return max(0, $rowNumber - 1);
    }

    // Simpan Sheet Baru
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'gid'        => 'required|string|max:100',
            'header_row' => 'required',
            'start_col'  => 'required',
        ]);

        $headerRowIndex = $this->parseHeaderRow($request->header_row);
        $startColIndex  = $this->parseStartCol($request->start_col);

        Sheet::create([
            'name'       => $request->name,
            'gid'        => $request->gid,
            'header_row' => $headerRowIndex,
            'start_col'  => $startColIndex,
            'is_active'  => true,
        ]);

        return redirect()->back()->with('success', 'Sheet baru berhasil ditambahkan!');
    }

    // Update Data Sheet
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'gid'        => 'required|string|max:100',
            'header_row' => 'required',
            'start_col'  => 'required',
        ]);

        $sheet = Sheet::findOrFail($id);

        $headerRowIndex = $this->parseHeaderRow($request->header_row);
        $startColIndex  = $this->parseStartCol($request->start_col);

        $sheet->update([
            'name'       => $request->name,
            'gid'        => $request->gid,
            'header_row' => $headerRowIndex,
            'start_col'  => $startColIndex,
        ]);

        return redirect()->back()->with('success', 'Data sheet berhasil diperbarui!');
    }

    public function toggleStatus($id)
    {
        $sheet = Sheet::findOrFail($id);
        $sheet->is_active = !$sheet->is_active;
        $sheet->save();

        $status = $sheet->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Sheet '{$sheet->name}' berhasil {$status}!");
    }

    public function destroy($id)
    {
        $sheet = Sheet::findOrFail($id);
        $sheet->delete();

        return redirect()->back()->with('success', 'Sheet berhasil dihapus!');
    }
}