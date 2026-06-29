<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\SppPayment;
use App\Models\Finance;
use App\Models\Teacher;
use App\Models\TeacherSalary;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FinanceExport;
use App\Exports\PemasukanExport;
use App\Exports\PengeluaranExport;
use App\Exports\LaporanKasExport;


class AdminController extends Controller
{
    // ==========================================
    // MODUL DATA SISWA
    // ==========================================

    public function dataSiswa(Request $request)
    {
        $search = $request->input('search');

        // Menampilkan HANYA SISWA AKTIF
        $students = Student::with('user')
            ->where('status', 'aktif')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nis', 'like', "%{$search}%")
                      ->orWhere('guru_tpq', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(10); 

        return view('admin.siswa.index', compact('students', 'search'));
    }

    public function storeSiswa(Request $request)
    {
        $request->validate([
            'nis' => 'required|numeric|unique:students,nis|unique:users,nis',
            'nama' => 'required|string|max:255',
            'nama_ortu' => 'required|string|max:255', 
            'email_ortu' => 'required|email|unique:users,email',
            'tanggal_lahir' => 'required|date',
            'guru_tpq' => 'required|string|max:255',
        ]);

        $passwordFormat = date('dmY', strtotime($request->tanggal_lahir)); 

        $ortu = User::create([
            'name' => $request->nama_ortu, 
            'email' => $request->email_ortu,
            'nis' => $request->nis, 
            'tanggal_lahir' => $request->tanggal_lahir,
            'password' => Hash::make($passwordFormat),
            'role' => 'orang_tua',
        ]);

        Student::create([
            'user_id' => $ortu->id,
            'nis' => $request->nis,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'guru_tpq' => $request->guru_tpq,
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Data Siswa dan Akun Orang Tua berhasil ditambahkan!');
    }

    public function updateSiswa(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $user_id = $student->user_id;

        $request->validate([
            'nis' => 'required|numeric|unique:students,nis,' . $student->id . '|unique:users,nis,' . $user_id,
            'nama' => 'required|string|max:255',
            'nama_ortu' => 'required|string|max:255', // <-- Tambahan Validasi
            'email_ortu' => 'required|email|unique:users,email,' . $user_id,
            'tanggal_lahir' => 'required|date',
            'guru_tpq' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($user_id);
        $user->update([
            'name' => $request->nama_ortu,
            'email' => $request->email_ortu,
            'nis' => $request->nis,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        $student->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'guru_tpq' => $request->guru_tpq,
        ]);

        return back()->with('success', 'Data Siswa berhasil diperbarui!');
    }

    public function resetPassword($id)
    {
        $siswa = \App\Models\Student::findOrFail($id);
        
        $user = \App\Models\User::where('id', $siswa->user_id)->first();

        if (!$user) {
            return back()->withErrors(['Akun wali murid belum terdaftar atau tidak ditemukan untuk siswa ini.']);
        }

        $defaultPassword = date('dmY', strtotime($siswa->tanggal_lahir));

        $user->password = Hash::make($defaultPassword);
        $user->save();

        return redirect()->route('admin.siswa')->with('success', "Password untuk akun {$user->email} berhasil direset. Password saat ini kembali menjadi: {$defaultPassword}");
    }

    // ==========================================
    // MODUL ARSIP SISWA (BARU)
    // ==========================================

    public function pindahArsip($id)
    {
        $siswa = Student::findOrFail($id);
        $siswa->status = 'arsip';
        $siswa->save();

        return redirect()->route('admin.siswa')->with('success', "Data {$siswa->nama} berhasil dipindahkan ke Arsip.");
    }

    public function halamanArsip(Request $request)
    {
        $search = $request->input('search');

        $students = Student::with('user')
            ->where('status', 'arsip')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nis', 'like', "%{$search}%")
                      ->orWhere('guru_tpq', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(10);
            
        // Catatan: Pastikan Anda telah membuat view admin/siswa/arsip.blade.php
        return view('admin.siswa.arsip', compact('students', 'search'));
    }

    public function kembalikanArsip($id)
    {
        $siswa = Student::findOrFail($id);
        $siswa->status = 'aktif';
        $siswa->save();

        return redirect()->route('admin.siswa.halaman-arsip')->with('success', "Data {$siswa->nama} berhasil diaktifkan kembali.");
    }

    public function hapusPermanen($id)
    {
        $siswa = Student::findOrFail($id);
        $userId = $siswa->user_id;

        $siswa->delete();

        if ($userId) {
            SppPayment::where('user_id', $userId)->delete();
            User::where('id', $userId)->delete();
        }

        return redirect()->route('admin.siswa.halaman-arsip')->with('success', 'Data siswa beserta akun dan riwayatnya dihapus secara permanen.');
    }


    // ==========================================
    // MODUL DASHBOARD & SPP (REKAM)
    // ==========================================

    public function dashboard(Request $request)
    {
        $bulanAktif = $request->input('bulan', date('F')); 
        $tahunAktif = $request->input('tahun', date('Y'));
        $guruAktif = $request->input('guru_tpq', 'Semua Guru');

        // Pastikan dropdown guru hanya menampilkan guru yang siswanya masih aktif
        $listGuru = Student::select('guru_tpq')
                           ->whereNotNull('guru_tpq')
                           ->where('status', 'aktif')
                           ->distinct()
                           ->pluck('guru_tpq');

        // Hanya hitung tagihan SPP untuk SISWA AKTIF
        $studentsQuery = Student::with(['user', 'sppPayments' => function($query) use ($bulanAktif, $tahunAktif) {
            $query->where('bulan', $bulanAktif)->where('tahun', $tahunAktif);
        }])->where('status', 'aktif')->orderBy('nama', 'asc');

        if ($guruAktif !== 'Semua Guru') {
            $studentsQuery->where('guru_tpq', $guruAktif);
        }

        $students = $studentsQuery->get();

        $totalSiswa = $students->count();
        $sudahBayarCount = 0;

        foreach ($students as $siswa) {
            $payment = $siswa->sppPayments->first();
            $siswa->status_spp = $payment ? $payment->status : 'Belum Lunas';
            $siswa->metode_pembayaran = $payment ? $payment->metode : null;
            
            if ($siswa->status_spp === 'Sudah Lunas' || $siswa->status_spp === 'Sudah Bayar') {
                $sudahBayarCount++;
                $siswa->status_spp = 'Sudah Lunas';
            }
        }

        $belumBayarCount = $totalSiswa - $sudahBayarCount;
        $persenTerbayar = $totalSiswa > 0 ? round(($sudahBayarCount / $totalSiswa) * 100) : 0;

        return view('dashboard', compact('students', 'belumBayarCount', 'persenTerbayar', 'bulanAktif', 'tahunAktif', 'guruAktif', 'listGuru'));
    }

    public function ubahLunas(Request $request, $student_id)
    {
        $student = Student::findOrFail($student_id);
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        SppPayment::updateOrCreate(
            ['user_id' => $student->user_id, 'bulan' => $bulan, 'tahun' => $tahun],
            ['status' => 'Sudah Lunas', 'metode' => 'Offline']
        );

        Finance::create([
            'jenis' => 'Pemasukan',
            'kategori' => 'SPP',
            'nominal' => 30000,
            'deskripsi' => 'SPP ' . $student->nama . ' bulan ' . $bulan . ' ' . $tahun . ' (Tunai/Offline)',
            'tanggal' => now(),
        ]);

        return back()->with('success', 'Pembayaran SPP ' . $student->nama . ' berhasil diperbarui menjadi Sudah Lunas.');
    }

    // ==========================================
    // MODUL PEMASUKAN
    // ==========================================

    public function pemasukan(Request $request)
    {
        $bulanAktif = str_pad($request->input('bulan', date('m')), 2, '0', STR_PAD_LEFT); 
        $tahunAktif = $request->input('tahun', date('Y'));

        $namaBulanArr = [
            '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', 
            '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
        ];
        $namaBulan = $namaBulanArr[$bulanAktif];

        $totalBulanIni = Finance::where('jenis', 'Pemasukan')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->sum('nominal');

        $query = Finance::where('jenis', 'Pemasukan')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->orderBy('tanggal', 'desc');

        if ($request->filled('kategori') && $request->kategori != 'Semua Kategori') {
            $query->where('kategori', $request->kategori);
        }

        $pemasukan = $query->paginate(10);

        return view('admin.keuangan.pemasukan', compact('pemasukan', 'totalBulanIni', 'bulanAktif', 'tahunAktif', 'namaBulan'));
    }

    public function storePemasukan(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string',
            'nominal' => 'required|numeric',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'bukti_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // Wajib upload!
        ], [
            'bukti_file.required' => 'Bukti file (struk/kwitansi) wajib diunggah!',
            'bukti_file.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_file.max' => 'Ukuran file maksimal 2 MB.'
        ]);

        $path = null;
        if ($request->hasFile('bukti_file')) {
            $file = $request->file('bukti_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('bukti_pemasukan', $filename, 'public');
        }

        Finance::create([
            'jenis' => 'Pemasukan',
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'bukti_file' => $path,
        ]);

        return back()->with('success', 'Catatan pemasukan dan bukti file berhasil ditambahkan!');
    }

    public function updatePemasukan(Request $request, $id)
    {
        $finance = Finance::findOrFail($id);
        $request->validate([
            'kategori' => 'required|string',
            'nominal' => 'required|numeric',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'bukti_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Boleh kosong jika tidak ingin ganti gambar
        ]);

        $data = $request->only(['kategori', 'nominal', 'deskripsi', 'tanggal']);

        if ($request->hasFile('bukti_file')) {
            // Hapus file lama jika ada
            if ($finance->bukti_file) {
                Storage::disk('public')->delete($finance->bukti_file);
            }
            // Upload file baru
            $file = $request->file('bukti_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $data['bukti_file'] = $file->storeAs('bukti_pemasukan', $filename, 'public');
        }

        $finance->update($data);
        return back()->with('success', 'Data pemasukan berhasil diperbarui!');
    }

    public function destroyPemasukan($id)
    {
        $finance = Finance::findOrFail($id);
        
        // Hapus file buktinya dari folder penyimpanan jika ada
        if ($finance->bukti_file) {
            Storage::disk('public')->delete($finance->bukti_file);
        }
        
        $finance->delete();
        return back()->with('success', 'Catatan pemasukan beserta buktinya berhasil dihapus dari sistem!');
    }

    public function exportPemasukanPdf(Request $request)
    {
        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;
        $kategori = $request->kategori;

        $query = Finance::where('jenis', 'Pemasukan')->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->orderBy('tanggal', 'asc');
        if ($kategori && $kategori != 'Semua Kategori') $query->where('kategori', $kategori);

        $pemasukan = $query->get();
        $totalPemasukan = $pemasukan->sum('nominal');

        $namaBulanArr = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
        $namaBulan = $namaBulanArr[$bulan];

        $pdf = Pdf::loadView('admin.keuangan.pdf_pemasukan', compact('pemasukan', 'totalPemasukan', 'namaBulan', 'tahun', 'kategori'));
        return $pdf->download('Laporan_Pemasukan_TPQ_'.$namaBulan.'_'.$tahun.'.pdf');
    }

    public function exportPemasukanExcel(Request $request)
    {
        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;
        $kategori = $request->kategori;

        $namaBulanArr = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
        $namaBulan = $namaBulanArr[$bulan];

        return Excel::download(new PemasukanExport($bulan, $tahun, $kategori), 'Laporan_Pemasukan_TPQ_'.$namaBulan.'_'.$tahun.'.xlsx');
    }

    // ==========================================
    // MODUL PENGELUARAN
    // ==========================================

    public function pengeluaran(Request $request)
    {
        $bulanAktif = str_pad($request->input('bulan', date('m')), 2, '0', STR_PAD_LEFT); 
        $tahunAktif = $request->input('tahun', date('Y'));

        $namaBulanArr = [
            '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', 
            '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
        ];
        $namaBulan = $namaBulanArr[$bulanAktif];

        $totalBulanIni = Finance::where('jenis', 'Pengeluaran')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->sum('nominal');
        
        $atkCount = Finance::where('jenis', 'Pengeluaran')->where('kategori', 'ATK')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->count();
        $atkTotal = Finance::where('jenis', 'Pengeluaran')->where('kategori', 'ATK')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->sum('nominal');

        $kegiatanCount = Finance::where('jenis', 'Pengeluaran')->whereIn('kategori', ['Kegiatan', 'Lomba'])->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->count();
        $kegiatanTotal = Finance::where('jenis', 'Pengeluaran')->whereIn('kategori', ['Kegiatan', 'Lomba'])->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->sum('nominal');

        $totalPemasukan = Finance::where('jenis', 'Pemasukan')->sum('nominal');
        $totalPengeluaranSemua = Finance::where('jenis', 'Pengeluaran')->sum('nominal');
        $saldoKas = $totalPemasukan - $totalPengeluaranSemua;
        
        $statusAnggaran = $saldoKas < 0 ? 'Defisit (Minus)' : 'Aman';
        $warnaAnggaran = $saldoKas < 0 ? 'text-red-600' : 'text-green-600'; 
        $bgAnggaran = $saldoKas < 0 ? 'bg-red-100' : 'bg-green-100';

        $query = Finance::where('jenis', 'Pengeluaran')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->orderBy('tanggal', 'desc');
        if ($request->filled('kategori') && $request->kategori != 'Semua Kategori') $query->where('kategori', $request->kategori);
        $pengeluaran = $query->paginate(10);

        return view('admin.keuangan.pengeluaran', compact('pengeluaran', 'totalBulanIni', 'atkTotal', 'atkCount', 'kegiatanTotal', 'kegiatanCount', 'saldoKas', 'statusAnggaran', 'warnaAnggaran', 'bgAnggaran', 'bulanAktif', 'tahunAktif', 'namaBulan'));
    }

    public function storePengeluaran(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string',
            'nominal' => 'required|numeric',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'bukti_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // Wajib upload!
        ], [
            'bukti_file.required' => 'Bukti file (struk/nota) wajib diunggah!',
            'bukti_file.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_file.max' => 'Ukuran file maksimal 2 MB.'
        ]);

        $path = null;
        if ($request->hasFile('bukti_file')) {
            $file = $request->file('bukti_file');
            $filename = time() . '_pengeluaran_' . $file->getClientOriginalName();
            $path = $file->storeAs('bukti_pengeluaran', $filename, 'public');
        }

        Finance::create([
            'jenis' => 'Pengeluaran',
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'bukti_file' => $path,
        ]);

        return back()->with('success', 'Catatan pengeluaran dan bukti file berhasil ditambahkan!');
    }

    public function destroyPengeluaran($id)
    {
        $finance = Finance::findOrFail($id);

        // Validasi: Tolak penghapusan jika kategorinya adalah Gaji Guru
        if ($finance->kategori === 'Gaji Guru') {
            return back()->withErrors(['Data "Gaji Guru" tidak boleh dihapus dari menu Pengeluaran. Silakan kelola melalui modul Gaji Guru.']);
        }

        // Hapus file buktinya dari folder penyimpanan jika ada
        if ($finance->bukti_file) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($finance->bukti_file);
        }

        $finance->delete();
        return back()->with('success', 'Catatan pengeluaran beserta file buktinya berhasil dihapus!');
    }

    public function exportPengeluaranPdf(Request $request)
    {
        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;
        $kategori = $request->kategori;

        $query = Finance::where('jenis', 'Pengeluaran')->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->orderBy('tanggal', 'asc');
        if ($kategori && $kategori != 'Semua Kategori') $query->where('kategori', $kategori);

        $pengeluaran = $query->get();
        $totalPengeluaran = $pengeluaran->sum('nominal');
        $namaBulanArr = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
        $namaBulan = $namaBulanArr[$bulan];

        $pdf = Pdf::loadView('admin.keuangan.pdf_pengeluaran', compact('pengeluaran', 'totalPengeluaran', 'namaBulan', 'tahun', 'kategori'));
        return $pdf->download('Laporan_Pengeluaran_TPQ_'.$namaBulan.'_'.$tahun.'.pdf');
    }

    public function exportPengeluaranExcel(Request $request)
    {
        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;
        $kategori = $request->kategori;
        $namaBulanArr = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
        $namaBulan = $namaBulanArr[$bulan];

        return Excel::download(new PengeluaranExport($bulan, $tahun, $kategori), 'Laporan_Pengeluaran_TPQ_'.$namaBulan.'_'.$tahun.'.xlsx');
    }

    // ==========================================
    // MODUL GAJI GURU TPQ
    // ==========================================

    public function gajiGuru(Request $request)
    {
        $bulanAktif = str_pad($request->input('bulan', date('m')), 2, '0', STR_PAD_LEFT); 
        $tahunAktif = $request->input('tahun', date('Y'));
        $search = $request->input('search');

        $namaBulanArr = [
            '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', 
            '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
        ];
        $namaBulan = $namaBulanArr[$bulanAktif];

        $allTeachers = Teacher::with(['salaries' => function($q) use ($bulanAktif, $tahunAktif) {
            $q->where('bulan', $bulanAktif)->where('tahun', $tahunAktif);
        }])->get();

        $totalGuru = $allTeachers->count();
        $gajiTetap = 200000;
        $totalAnggaran = $totalGuru * $gajiTetap;
        $sudahBayarCount = 0;

        foreach ($allTeachers as $guru) {
            $salary = $guru->salaries->first();
            if ($salary && $salary->status === 'Sudah Dibayar') $sudahBayarCount++;
        }

        $belumBayarCount = $totalGuru - $sudahBayarCount;
        $menungguPembayaran = $belumBayarCount * $gajiTetap;

        $query = Teacher::with(['salaries' => function($q) use ($bulanAktif, $tahunAktif) {
            $q->where('bulan', $bulanAktif)->where('tahun', $tahunAktif);
        }])->orderBy('nama', 'asc');

        if ($search) $query->where('nama', 'like', "%{$search}%")->orWhere('nip', 'like', "%{$search}%");
        $teachers = $query->paginate(10);

        foreach ($teachers as $guru) {
            $salary = $guru->salaries->first();
            $guru->status_gaji = $salary ? $salary->status : 'Belum Dibayar';
        }

        return view('admin.keuangan.gaji', compact('teachers', 'totalAnggaran', 'totalGuru', 'sudahBayarCount', 'menungguPembayaran', 'belumBayarCount', 'bulanAktif', 'tahunAktif', 'namaBulan', 'search', 'gajiTetap'));
    }

    public function storeGuru(Request $request)
    {
        $request->validate(['nip' => 'required|numeric|unique:teachers,nip', 'nama' => 'required|string|max:255']);
        Teacher::create($request->only(['nip', 'nama']));
        return back()->with('success', 'Data Guru berhasil ditambahkan!');
    }

    public function updateGuru(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $request->validate(['nip' => 'required|numeric|unique:teachers,nip,' . $teacher->id, 'nama' => 'required|string|max:255']);
        $teacher->update($request->only(['nip', 'nama']));
        return back()->with('success', 'Data Guru berhasil diperbarui!');
    }

    public function destroyGuru($id)
    {
        Teacher::findOrFail($id)->delete();
        return back()->with('success', 'Data Guru berhasil dihapus!');
    }

    public function bayarGaji(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $gajiTetap = 200000;

        TeacherSalary::updateOrCreate(['teacher_id' => $teacher->id, 'bulan' => $bulan, 'tahun' => $tahun], ['status' => 'Sudah Dibayar']);

        $namaBulanArr = [
            '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', 
            '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
        ];
        $namaBulanTeks = $namaBulanArr[$bulan];

        Finance::create([
            'jenis' => 'Pengeluaran', 'kategori' => 'Gaji Guru', 'nominal' => $gajiTetap,
            'deskripsi' => 'Pembayaran Gaji ' . $teacher->nama . ' periode ' . $namaBulanTeks . ' ' . $tahun,
            'tanggal' => now(),
        ]);

        return back()->with('success', 'Gaji ' . $teacher->nama . ' berhasil dibayarkan dan dicatat ke Pengeluaran!');
    }

    // ==========================================
    // MODUL LAPORAN KEUANGAN
    // ==========================================

    public function laporan(Request $request)
    {
        $bulanAktif = str_pad($request->input('bulan', date('m')), 2, '0', STR_PAD_LEFT); 
        $tahunAktif = $request->input('tahun', date('Y'));

        $semesterAktif = $request->input('semester');
        if (!$semesterAktif) {
            $semesterAktif = ($bulanAktif <= 6) ? 1 : 2; 
        }

        $namaBulanArr = [
            '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', 
            '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
        ];
        $namaBulan = $namaBulanArr[$bulanAktif];

        $totalPemasukanBulanIni = Finance::where('jenis', 'Pemasukan')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->sum('nominal');
        $totalPengeluaranBulanIni = Finance::where('jenis', 'Pengeluaran')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)->sum('nominal');
        $saldoAkhir = Finance::where('jenis', 'Pemasukan')->sum('nominal') - Finance::where('jenis', 'Pengeluaran')->sum('nominal');

        // ===============================================
        // GRAFIK TREND (BERDASARKAN SEMESTER 1 / 2)
        // ===============================================
        $chartLabels = [];
        $chartPemasukan = [];
        $chartPengeluaran = [];

        // Tentukan batas loop bulan berdasarkan semester
        $startBulan = ($semesterAktif == 1) ? 1 : 7;
        $endBulan = ($semesterAktif == 1) ? 6 : 12;

        for ($i = $startBulan; $i <= $endBulan; $i++) {
            $monthStr = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            $chartLabels[] = $namaBulanArr[$monthStr] . ' ' . $tahunAktif;
            $chartPemasukan[] = Finance::where('jenis', 'Pemasukan')->whereMonth('tanggal', $monthStr)->whereYear('tanggal', $tahunAktif)->sum('nominal');
            $chartPengeluaran[] = Finance::where('jenis', 'Pengeluaran')->whereMonth('tanggal', $monthStr)->whereYear('tanggal', $tahunAktif)->sum('nominal');
        }

        // ===============================================

        $rincianPemasukan = Finance::where('jenis', 'Pemasukan')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)
            ->selectRaw('kategori, count(*) as total_transaksi, sum(nominal) as total_nominal')->groupBy('kategori')->orderByDesc('total_nominal')->get();

        $rincianPengeluaran = Finance::where('jenis', 'Pengeluaran')->whereMonth('tanggal', $bulanAktif)->whereYear('tanggal', $tahunAktif)
            ->selectRaw('kategori, count(*) as total_transaksi, sum(nominal) as total_nominal')->groupBy('kategori')->orderByDesc('total_nominal')->get();

        return view('admin.keuangan.laporan', compact(
            'bulanAktif', 'tahunAktif', 'namaBulan', 'semesterAktif', 
            'totalPemasukanBulanIni', 'totalPengeluaranBulanIni', 'saldoAkhir', 
            'chartLabels', 'chartPemasukan', 'chartPengeluaran', 
            'rincianPemasukan', 'rincianPengeluaran'
        ));
    }

    public function exportPdf(Request $request)
    {
        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;

        $transaksi = Finance::whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->orderBy('tanggal', 'asc')->get();
        $totalPemasukan = $transaksi->where('jenis', 'Pemasukan')->sum('nominal');
        $totalPengeluaran = $transaksi->where('jenis', 'Pengeluaran')->sum('nominal');

        $namaBulanArr = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
        $namaBulan = $namaBulanArr[$bulan];

        $pdf = Pdf::loadView('admin.keuangan.pdf', compact('transaksi', 'totalPemasukan', 'totalPengeluaran', 'namaBulan', 'tahun'));
        return $pdf->download('Laporan_Keuangan_TPQ_'.$namaBulan.'_'.$tahun.'.pdf');
    }

    public function exportExcel(Request $request)
    {
        // Ambil bulan dan tahun dari parameter URL, default ke bulan/tahun saat ini
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $namaBulanArr = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
        ];
        $namaBulan = $namaBulanArr[$bulan];

        $namaFile = 'Laporan_Kas_TPQ_' . $namaBulan . '_' . $tahun . '.xlsx';

        return Excel::download(new LaporanKasExport($bulan, $tahun), $namaFile);
    }
}