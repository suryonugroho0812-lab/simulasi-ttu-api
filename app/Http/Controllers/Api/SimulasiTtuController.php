<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SimulasiTtuController extends Controller
{
    public function hitung(Request $request)
    {
        $request->validate([
            'plafond' => 'required|numeric|min:1',
        ]);

        $plafond = $request->plafond;
        $tenors = [6, 12, 18, 20, 24, 30, 36, 42, 48];
        
        // Formula bunga dari Excel: =IF(A4>10000000;0,0165;0,017)
        $bunga = $plafond > 10000000 ? 0.0165 : 0.017;
        
        // Simpanan Wajib fix
        $simpananWajib = 10000;

        $hasil = [];

        foreach ($tenors as $tenor) {
            // Formula dari Excel: =(A4/B5)+(A4*F4)
            $jumlahAngsuran = ($plafond / $tenor) + ($plafond * $bunga);
            
            // Formula dari Excel: =SUM(C5:D5)
            $angsuranPerbulan = $jumlahAngsuran + $simpananWajib;
            
            // Total angsuran = angsuran per bulan × tenor
            $totalAngsuran = $angsuranPerbulan * $tenor;

            $hasil[] = [
                'tenor' => $tenor,
                'jumlah_angsuran' => round($jumlahAngsuran, 0),
                'simpanan_wajib' => $simpananWajib,
                'angsuran_perbulan' => round($angsuranPerbulan, 0),
                'total_angsuran' => round($totalAngsuran, 0),
            ];
        }

        // === BAGIAN RINCIAN ===
        
        // Formula Percetakan: =IFS(A4<5000000;30000;A4<=10000000;40000;A4>10000000;50000)
        if ($plafond < 5000000) {
            $percetakan = 30000;
        } elseif ($plafond <= 10000000) {
            $percetakan = 40000;
        } else {
            $percetakan = 50000;
        }
        
        $beaMaterai = $percetakan; // Bea Materai = Percetakan
        
        // Administrasi & Percetakan: =3%*D18+F19
        $administrasiPercetakan = ($plafond * 0.03) + $percetakan;
        
        // Jumlah Potongan: =SUM(C19:C20)
        $jumlahPotongan = $beaMaterai + $administrasiPercetakan;
        
        // Sisa: =D18-C19-C20
        $sisa = $plafond - $beaMaterai - $administrasiPercetakan;

        $rincian = [
            'plafond' => $plafond,
            'percetakan' => $percetakan,
            'bea_materai' => $beaMaterai,
            'administrasi_percetakan' => round($administrasiPercetakan, 0),
            'jumlah_potongan' => round($jumlahPotongan, 0),
            'sisa' => round($sisa, 0),
            // Input manual dari user (default 0, akan diisi di Flutter)
            'simpanan_pokok_wajib' => 0,
            'simpanan_sukarela' => 0,
            'pelunasan_pinjaman_lama' => 0,
            'tab_beki_1x_angsuran' => 0,
            'biaya_notaris' => 0,
        ];

        return response()->json([
            'plafond' => $plafond,
            'bunga_rate' => $bunga,
            'bunga_persen' => ($bunga * 100) . '%',
            'simpanan_wajib' => $simpananWajib,
            'data' => $hasil,
            'rincian' => $rincian,
        ]);
    }

    public function hitungPencairan(Request $request)
    {
        $request->validate([
            'sisa' => 'required|numeric',
            'simpanan_pokok_wajib' => 'nullable|numeric',
            'simpanan_sukarela' => 'nullable|numeric',
            'pelunasan_pinjaman_lama' => 'nullable|numeric',
            'tab_beki_1x_angsuran' => 'nullable|numeric',
            'biaya_notaris' => 'nullable|numeric',
        ]);

        $sisa = $request->sisa;
        $simpananPokokWajib = $request->simpanan_pokok_wajib ?? 0;
        $simpananSukarela = $request->simpanan_sukarela ?? 0;
        $pelunasanPinjamanLama = $request->pelunasan_pinjaman_lama ?? 0;
        $tabBeki = $request->tab_beki_1x_angsuran ?? 0;
        $biayaNotaris = $request->biaya_notaris ?? 0;

        // Jumlah: =SUM(C25:C29)
        $jumlah = $simpananPokokWajib + $simpananSukarela + $pelunasanPinjamanLama + $tabBeki + $biayaNotaris;
        
        // Jumlah Pencairan: =D22-D30
        $jumlahPencairan = $sisa - $jumlah;

        return response()->json([
            'jumlah' => $jumlah,
            'jumlah_pencairan' => $jumlahPencairan,
        ]);
    }
}