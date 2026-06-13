<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InternshipApplicationController extends Controller {
    // 1. Menampilkan daftar lowongan magang
    public function index() {
        $internships = DB::table('internships')->get();
        return response()->json(['status' => 'success', 'data' => $internships], 200);
    }

    // 2. Menampilkan detail lowongan magang
    public function show($id) {
        $internship = DB::table('internships')->where('id', $id)->first();
        if (!$internship) { return response()->json(['message' => 'Data tidak ditemukan'], 404); }
        return response()->json(['status' => 'success', 'data' => $internship], 200);
    }

    // 3. Memproses Form Pengajuan Magang (Validasi & Simpan)
    public function store(Request $request, $id) {
        $request->validate([ 'cv_file' => 'required|mimes:pdf|max:2048' ]);

        $inserted = DB::table('applications')->insert([
            'user_id' => 1, // Dummy User ID login mahasiswa
            'internship_id' => $id, 
            'status' => 'pending', 
            'created_at' => now(), 
            'updated_at' => now()
        ]);

        if ($inserted) { return response()->json(['message' => 'Pengajuan magang berhasil dikirim!'], 201); }
        return response()->json(['message' => 'Proses pengajuan gagal.'], 400);
    }

    // 4. Cek Status Pengajuan Milik Mahasiswa
    public function myApplications() {
        $myApps = DB::table('applications')->where('user_id', 1)->get();
        return response()->json(['status' => 'success', 'data' => $myApps], 200);
    }

    // 5. Membatalkan Pengajuan Magang
    public function destroy($id) {
        $deleted = DB::table('applications')->where('id', $id)->delete();
        if ($deleted) { return response()->json(['message' => 'Pengajuan berhasil dibatalkan.'], 200); }
        return response()->json(['message' => 'Data pengajuan tidak ditemukan.'], 404);
    }
}