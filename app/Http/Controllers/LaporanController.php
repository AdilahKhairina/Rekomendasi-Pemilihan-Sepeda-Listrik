<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Perhitungan;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use FPDF;

class LaporanController extends Controller
{
    protected $pdf;
    public function __construct()
    {
        $this->pdf = new FPDF;
    }public function laporan_ranking(Request $request)
{
    $query = $this->data($request); // Ambil hasil perangkingan SAW (urutan descending)

    $this->pdf->AddPage('P', 'A4');

    // Judul Laporan
    $this->pdf->SetFont('Arial', 'B', 14);
    $this->pdf->SetTextColor(0);
    $this->pdf->Cell(190, 10, "LAPORAN HASIL PERHITUNGAN ", 0, 1, 'C');

    // Spasi
    $this->pdf->Ln(4);

    // Header Tabel
    $this->pdf->SetFont('Arial', 'B', 10);
    $this->pdf->SetFillColor(230, 230, 230);
    $this->pdf->SetDrawColor(0);
    $this->pdf->Cell(20, 8, "Ranking", 1, 0, 'C', true);
    $this->pdf->Cell(125, 8, "Nama Sepeda Listrik", 1, 0, 'L', true);
    $this->pdf->Cell(30, 8, "Bobot", 1, 0, 'C', true);
    $this->pdf->Ln();

    // Isi Tabel
    $this->pdf->SetFont('Arial', '', 10);
    foreach ($query as $index => $row) {
        $this->pdf->Cell(20, 7, $index + 1, 1, 0, 'C');
        $this->pdf->Cell(125, 7, $row[0], 1, 0, 'L');
        $this->pdf->Cell(30, 7, number_format($row[1], 4), 1, 0, 'C');
        $this->pdf->Ln();
    }

    // Footer tanggal cetak
    $this->pdf->Ln(10);
    $this->pdf->SetFont('Arial', 'I', 9);
  

    $this->pdf->Output("Laporan_Ranking_SAW.pdf", 'I');
    exit;
}

public function data(Request $request)
{
    $kriterias = Kriteria::orderBy('kode', 'asc')->get();
    $alternatifs = Alternatif::orderBy('alternatif', 'asc')->get();
    $perhitungan = Perhitungan::all();
    $sum_kriteria = $kriterias->count();

    $array_bobot = [];

    foreach ($alternatifs as $alternatif) {
        foreach ($kriterias as $kriteria) {
            $nilai = $perhitungan->where('alternatif_uuid', $alternatif->uuid)
                                 ->where('kriteria_uuid', $kriteria->uuid)
                                 ->first();

            if ($nilai) {
                $max = $perhitungan->where('kriteria_uuid', $kriteria->uuid)->max('bobot');
                $min = $perhitungan->where('kriteria_uuid', $kriteria->uuid)->min('bobot');

                if ($kriteria->atribut == 'BENEFIT') {
                    $hasil = $nilai->bobot / $max;
                } else {
                    $hasil = $min / $nilai->bobot;
                }

                $array_bobot[] = round($hasil, 3);
            }
        }
    }

    $matriks = array_chunk($array_bobot, $sum_kriteria);
    $bobot_db = $kriterias->pluck('bobot')->toArray();

    $preferensi = [];
    foreach ($matriks as $i => $row) {
        $total = 0;
        foreach ($row as $j => $nilai) {
            $total += $nilai * $bobot_db[$j];
        }
        $preferensi[] = [$alternatifs[$i]->keterangan, round($total, 4), $alternatifs[$i]->alternatif];
    }

$scores = array_column($preferensi, 1);
$names = array_column($preferensi, 0);
array_multisort($scores, SORT_DESC, $names, SORT_ASC, $preferensi);

    return $preferensi;
}
}