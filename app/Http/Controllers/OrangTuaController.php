<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\SppPayment;
use App\Models\Finance;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class OrangTuaController extends Controller
{
    private function getNamaBulanIndo() {
        return [
            'January'=>'Januari', 'February'=>'Februari', 'March'=>'Maret', 'April'=>'April', 
            'May'=>'Mei', 'June'=>'Juni', 'July'=>'Juli', 'August'=>'Agustus', 
            'September'=>'September', 'October'=>'Oktober', 'November'=>'November', 'December'=>'Desember'
        ];
    }

    public function dashboard()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();

        if (!$student) {
            abort(404, 'Data anak belum dihubungkan ke akun ini.');
        }

        $riwayat = SppPayment::where('user_id', $user->id)
                             ->orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();

        $tahunIni = date('Y');
        $bulanUrutan = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $bulanSkgNama = date('F');
        $indexBulanSkg = array_search($bulanSkgNama, $bulanUrutan);

        // ==========================================
        // LOGIKA TITIK AWAL TAGIHAN (START DATE)
        // ==========================================
        $startIndex = 0; // Default: Januari
        
        // Jika data punya tanggal dibuat (created_at), hitung dari bulan dia masuk
        if ($student->created_at) {
            $studentJoinYear = $student->created_at->format('Y');
            $studentJoinMonth = $student->created_at->format('F');
            
            // Jika masuknya di tahun yang sama, tagihan mulai dari bulan dia masuk
            if ($studentJoinYear == $tahunIni) {
                $startIndex = array_search($studentJoinMonth, $bulanUrutan);
            } elseif ($studentJoinYear > $tahunIni) {
                $startIndex = 12; // Mencegah error jika tahun join lebih besar dari tahun ini
            }
        }

        // Scan tunggakan hanya dari bulan siswa masuk sampai bulan saat ini
        $daftarTunggakan = [];
        for ($i = $startIndex; $i <= $indexBulanSkg; $i++) {
            $namaBulanLoop = $bulanUrutan[$i];
            
            $cekBayar = SppPayment::where('user_id', $user->id)
                                  ->where('bulan', $namaBulanLoop)
                                  ->where('tahun', $tahunIni)
                                  ->first();

            if (!$cekBayar || $cekBayar->status !== 'Sudah Lunas') {
                $daftarTunggakan[] = [
                    'bulan_en' => $namaBulanLoop,
                    'bulan_id' => $this->getNamaBulanIndo()[$namaBulanLoop] ?? $namaBulanLoop,
                    'tahun' => $tahunIni
                ];
            }
        }

        $totalBulanTunggakan = count($daftarTunggakan);
        $totalNominalTunggakan = $totalBulanTunggakan * 30000;

        // Ambil data bulan tertua yang belum dibayar untuk opsi Eceran (1 Bulan)
        $bulanEceranData = $totalBulanTunggakan > 0 ? $daftarTunggakan[0] : null;

        return view('ortu.dashboard', compact(
            'student', 'riwayat', 'daftarTunggakan', 'totalBulanTunggakan', 
            'totalNominalTunggakan', 'bulanEceranData', 'tahunIni'
        ));
    }

    public function buatToken(Request $request)
    {
        $user = Auth::user();
        
        // Gunakan kunci dari dashboard Midtrans Sandbox kamu
        Config::$serverKey = 'MIDTRANS_SERVER_KEY'; 
        Config::$isProduction = false; 
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $jenis = $request->jenis; // 'single' atau 'all'
        $nominal = ($jenis === 'all') ? (int)$request->total_nominal : 30000;
        
        $orderId = 'SPP-' . $user->id . '-' . strtoupper($jenis) . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $nominal,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ==========================================
    // REKAP PEMBAYARAN SPP
    // ==========================================

    public function rekapPembayaran()
    {
        $user    = Auth::user();
        $student = Student::where('user_id', $user->id)->first();

        if (!$student) {
            abort(404, 'Data anak belum dihubungkan ke akun ini.');
        }

        $namaBulanArr = $this->getNamaBulanIndo();
        $bulanUrutan  = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        $tahunIni     = date('Y');

        // Ambil semua riwayat yang sudah lunas, urutkan terbaru dulu
        $riwayat = SppPayment::where('user_id', $user->id)
                             ->orderBy('tahun', 'desc')
                             ->orderByRaw("FIELD(bulan, 'December','November','October','September','August','July','June','May','April','March','February','January')")
                             ->get();

        // Hitung statistik
        $totalBayar  = $riwayat->where('status', 'Sudah Lunas')->count();
        $totalNominal = $totalBayar * 30000;

        // Hitung tunggakan untuk info tambahan
        $indexBulanSkg = array_search(date('F'), $bulanUrutan);
        $startIndex = 0;
        if ($student->created_at) {
            $studentJoinYear  = $student->created_at->format('Y');
            $studentJoinMonth = $student->created_at->format('F');
            if ($studentJoinYear == $tahunIni) {
                $startIndex = array_search($studentJoinMonth, $bulanUrutan);
            } elseif ($studentJoinYear > $tahunIni) {
                $startIndex = 12;
            }
        }
        $totalBulanWajib = ($startIndex <= $indexBulanSkg) ? ($indexBulanSkg - $startIndex + 1) : 0;
        $totalTunggakan  = $totalBulanWajib - $totalBayar;
        if ($totalTunggakan < 0) $totalTunggakan = 0;

        return view('ortu.rekap-pembayaran', compact(
            'student', 'riwayat', 'namaBulanArr',
            'totalBayar', 'totalNominal', 'totalTunggakan', 'tahunIni'
        ));
    }

    /**
     * Cetak PDF bukti pembayaran SATU transaksi
     */
    public function cetakBuktiPdf($id)
    {
        $user    = Auth::user();
        $student = Student::where('user_id', $user->id)->firstOrFail();

        $payment = SppPayment::where('id', $id)
                             ->where('user_id', $user->id)
                             ->firstOrFail();

        $namaBulanArr = $this->getNamaBulanIndo();
        $noBukti = 'TPQ-SPP-' . str_pad($payment->id, 5, '0', STR_PAD_LEFT);

        $html = view('ortu.pdf-bukti-spp', compact('student', 'payment', 'namaBulanArr', 'noBukti'))->render();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
            ->setPaper([0, 0, 419.53, 595.28], 'portrait')
            ->setOption('margin_top', 0)
            ->setOption('margin_right', 0)
            ->setOption('margin_bottom', 0)
            ->setOption('margin_left', 0)
            ->setOption('dpi', 150)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false);

        $filename = 'Bukti-SPP-' . $student->nama . '-' . ($namaBulanArr[$payment->bulan] ?? $payment->bulan) . '-' . $payment->tahun . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Cetak PDF rekap SEMUA pembayaran
     */
    public function cetakRekapPdf()
    {
        $user    = Auth::user();
        $student = Student::where('user_id', $user->id)->firstOrFail();

        $namaBulanArr = $this->getNamaBulanIndo();
        $bulanUrutan  = ['January','February','March','April','May','June','July','August','September','October','November','December'];

        $riwayat = SppPayment::where('user_id', $user->id)
                             ->orderBy('tahun', 'desc')
                             ->orderByRaw("FIELD(bulan, 'December','November','October','September','August','July','June','May','April','March','February','January')")
                             ->get();

        $totalBayar   = $riwayat->where('status', 'Sudah Lunas')->count();
        $totalNominal = $totalBayar * 30000;
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y');

        $html = view('ortu.pdf-rekap-spp', compact(
            'student', 'riwayat', 'namaBulanArr', 'totalBayar', 'totalNominal', 'tanggalCetak'
        ))->render();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
            ->setPaper('A4', 'portrait')
            ->setOption('margin_top', 0)
            ->setOption('margin_right', 0)
            ->setOption('margin_bottom', 0)
            ->setOption('margin_left', 0)
            ->setOption('dpi', 150)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false);

        $filename = 'Rekap-SPP-' . $student->nama . '-' . date('Y') . '.pdf';
        return $pdf->download($filename);
    }

    public function suksesBayar(Request $request)
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        $jenis = $request->jenis; 
        $metodePembayaran = $request->metode ?? 'Online Payment';

        if ($jenis === 'all') {
            // LUNASI SEMUA TUNGGAKAN
            $tunggakanData = $request->tunggakan_data;
            foreach ($tunggakanData as $item) {
                SppPayment::updateOrCreate(
                    ['user_id' => $user->id, 'bulan' => $item['bulan_en'], 'tahun' => $item['tahun']],
                    ['status' => 'Sudah Lunas', 'metode' => $metodePembayaran]
                );

                Finance::create([
                    'jenis' => 'Pemasukan', 'kategori' => 'SPP', 'nominal' => 30000,
                    'deskripsi' => 'SPP ' . $student->nama . ' bulan ' . ($this->getNamaBulanIndo()[$item['bulan_en']] ?? $item['bulan_en']) . ' ' . $item['tahun'] . ' (' . $metodePembayaran . ')',
                    'tanggal' => now(),
                ]);
            }
        } else {
            // LUNASI 1 BULAN SAJA (Bulan paling lama yang menunggak)
            $bulanEn = $request->bulan_eceran_en;
            $bulanId = $request->bulan_eceran_id;
            $tahun = $request->tahun;

            SppPayment::updateOrCreate(
                ['user_id' => $user->id, 'bulan' => $bulanEn, 'tahun' => $tahun],
                ['status' => 'Sudah Lunas', 'metode' => $metodePembayaran]
            );

            Finance::create([
                'jenis' => 'Pemasukan', 'kategori' => 'SPP', 'nominal' => 30000,
                'deskripsi' => 'SPP ' . $student->nama . ' bulan ' . $bulanId . ' ' . $tahun . ' (' . $metodePembayaran . ')',
                'tanggal' => now(),
            ]);
        }

        return response()->json(['status' => 'success']);
    }

    // ==========================================
    // PENGATURAN AKUN (GANTI PASSWORD)
    // ==========================================

    public function gantiPassword()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        return view('ortu.ganti-password', compact('student'));
    }

    public function updatePassword(Request $request)
    {
        // Validasi inputan form
        $request->validate([
            'current_password' => ['required', 'current_password'], // Memastikan password lama benar
            'password' => ['required', 'string', 'min:8', 'confirmed'], // Password baru min 8 karakter & harus sama dgn konfirmasi
        ], [
            'current_password.current_password' => 'Password saat ini yang Anda masukkan salah.',
            'password.min' => 'Password baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Simpan password baru ke database dengan enkripsi
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Kembalikan ke halaman dengan pesan sukses
        return back()->with('status', 'password-updated');
    }
}