<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;
use PDF;

class AntrianController extends Controller
{
    public function index()
    {
        return view('antrian.index');
    }

    public function ambilAntrian(Request $request)
    {
        $jenisLayanan = $request->jenis_layanan;

        // Tentukan prefix berdasarkan jenis layanan
        $prefix = '';
        switch ($jenisLayanan) {
            case 'Umum':
                $prefix = 'A';
                break;
            case 'BPJS':
                $prefix = 'B';
                break;
            case 'Asuransi Lainnya':
                $prefix = 'C';
                break;
        }

        // Ambil nomor antrian terakhir untuk jenis layanan ini hari ini
        $antrianTerakhir = Antrian::whereDate('tanggal', today())
            ->where('jenis_layanan', $jenisLayanan)
            ->orderBy('id', 'desc')
            ->first();

        // Generate nomor antrian baru
        $nomorBaru = 1;
        if ($antrianTerakhir) {
            // Extract number from existing antrian number (e.g., A001 -> 1)
            $lastNumber = intval(substr($antrianTerakhir->no_antrian, 1));
            $nomorBaru = $lastNumber + 1;
        }

        $noAntrian = $prefix . str_pad($nomorBaru, 3, '0', STR_PAD_LEFT);

        // Simpan ke database
        $antrian = Antrian::create([
            'tanggal' => now(),
            'no_antrian' => $noAntrian,
            'jenis_layanan' => $jenisLayanan,
            'status' => 'menunggu'
        ]);

        return redirect()->route('antrian.cetak', $antrian->id);
    }

    public function cetakAntrian($id)
    {
        $antrian = Antrian::findOrFail($id);

        $pdf = PDF::loadView('antrian.cetak', compact('antrian'));

        return $pdf->stream('antrian-' . $antrian->no_antrian . '.pdf');
    }

    public function dashboard()
    {
        $antriansHariIni = Antrian::whereDate('tanggal', today())
            ->orderBy('id', 'asc')
            ->get();

        return view('antrian.dashboard', compact('antriansHariIni'));
    }
    public function panggilAntrian($id)
    {
        $antrian = Antrian::findOrFail($id);

        // Update status antrian menjadi 'dipanggil'
        $antrian->update([
            'status' => 'dipanggil'
        ]);

        return redirect()->route('antrian.dashboard')->with('success', 'Antrian ' . $antrian->no_antrian . ' berhasil dipanggil');
    }
    public function panggilUlangAntrian($id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->status = 'dipanggil';
        $antrian->save(); // Simpan status
        $antrian->touch();

        return redirect()->route('antrian.dashboard')->with('success', 'Antrian ' . $antrian->no_antrian . ' berhasil **dipanggil ulang**.');
    }

    public function selesaiAntrian($id)
    {
        $antrian = Antrian::findOrFail($id);

        // Update status antrian menjadi 'selesai'
        $antrian->update([
            'status' => 'selesai'
        ]);

        return redirect()->route('antrian.dashboard')->with('success', 'Antrian ' . $antrian->no_antrian . ' telah diselesaikan');
    }
    public function monitor()
    {
        return view('antrian.monitor');
    }
}
