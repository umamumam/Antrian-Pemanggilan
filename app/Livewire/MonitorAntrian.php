<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Antrian;
use Carbon\Carbon;

/**
 * Komponen Livewire untuk menampilkan monitor antrian secara real-time.
 * Menggunakan polling untuk memperbarui data secara berkala.
 */
class MonitorAntrian extends Component
{
    // Properti untuk menyimpan data antrian
    public $antrianTerakhirDipanggil;
    public $antriansLoket = [];

    // Metode inisialisasi awal
    public function mount()
    {
        $this->loadAntrian();
    }

    /**
     * Metode untuk mengambil data antrian terbaru.
     * Metode ini akan dipanggil otomatis oleh polling Livewire (di view).
     */
    public function loadAntrian()
    {
        // 1. Antrian Terakhir Dipanggil (Status 'dipanggil' dan ID terbesar hari ini)
        $this->antrianTerakhirDipanggil = Antrian::whereDate('tanggal', today())
            ->where('status', 'dipanggil')
            ->orderBy('updated_at', 'desc')
            ->first();

        // 2. Data antrian per Loket/Layanan
        // Karena di skema hanya ada 3 jenis layanan, kita petakan ke Loket 1, 2, dan 3.
        $layananMap = [
            'Umum' => 'Loket 1',
            'BPJS' => 'Loket 2',
            'Asuransi Lainnya' => 'Loket 3',
        ];

        $this->antriansLoket = [];
        foreach ($layananMap as $layanan => $loketName) {

            // Hitung total antrian yang masih menunggu untuk layanan ini
            $antrianMenunggu = Antrian::whereDate('tanggal', today())
                ->where('jenis_layanan', $layanan)
                ->where('status', 'menunggu')
                ->count();

            // Ambil nomor antrian yang sedang dipanggil (jika ada) untuk layanan ini
            $antrianDipanggil = Antrian::whereDate('tanggal', today())
                ->where('jenis_layanan', $layanan)
                ->where('status', 'dipanggil')
                ->orderBy('id', 'desc')
                ->first();

            $this->antriansLoket[$loketName] = [
                'layanan' => $layanan,
                'total_menunggu' => $antrianMenunggu,
                'sedang_dipanggil' => $antrianDipanggil ? $antrianDipanggil->no_antrian : '—',
                // Helper untuk warna latar belakang
                'bg_color' => $this->getLoketColor($loketName)
            ];
        }

        // Tambahkan placeholder Loket 4, 5, 6 agar sesuai dengan tampilan gambar
        for ($i = 4; $i <= 6; $i++) {
            $loketName = "Loket {$i}";
             if (!isset($this->antriansLoket[$loketName])) {
                 $this->antriansLoket[$loketName] = [
                    'layanan' => 'Tutup',
                    'total_menunggu' => 0,
                    'sedang_dipanggil' => '—',
                    'bg_color' => $this->getLoketColor($loketName)
                 ];
             }
        }
    }

    /**
     * Helper untuk mendapatkan kelas warna Loket (menggunakan Bootstrap).
     */
    private function getLoketColor($loketName)
    {
        switch ($loketName) {
            case 'Loket 1': return 'bg-light text-primary border-primary';
            case 'Loket 2': return 'bg-light text-info border-info';
            case 'Loket 3': return 'bg-light text-warning border-warning';
            case 'Loket 4': return 'bg-light text-success border-success';
            case 'Loket 5': return 'bg-light text-danger border-danger';
            case 'Loket 6': return 'bg-light text-secondary border-secondary';
            default: return 'bg-white border-muted';
        }
    }

    /**
     * Render komponen Livewire.
     */
    public function render()
    {
        return view('livewire.monitor-antrian');
    }
}
