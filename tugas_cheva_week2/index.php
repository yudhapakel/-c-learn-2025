<?php
// --- SOAL 1: MEMBUAT DATA ---

$mahasiswa = [
    "nama" => "Yudha Harwanto Putra", 
    "prodi" => "S1 Rekayasa Perangkat Lunak",
    "fakultas" => "Informatika",
    "sisa_uang" => 5000000,    
    "hutang_perpustakaan" => false, 
    "ipk" => 3.4           
];

// --- SOAL 2: HITUNG BIAYA SKS ---
$jumlah_sks = 20;
$harga_per_sks = 150000;


$total_tagihan = $jumlah_sks * $harga_per_sks;


$sisa_uang_akhir = $mahasiswa["sisa_uang"] - $total_tagihan;

// --- SOAL 3: CEK KELAYAKAN KEUANGAN (FUNCTION) ---
function cekKeuangan($sisa_duit) {
    if ($sisa_duit >= 0) {
        return "Lunas, bisa ambil KRS";
    } else {
        return "Ditolak, uang kurang!";
    }
}


$status_keuangan = cekKeuangan($sisa_uang_akhir);

// --- SOAL 4: VALIDASI AKADEMIK ---


$is_lolos = ($mahasiswa["ipk"] > 3.0 && $sisa_uang_akhir >= 0) || 
            ($mahasiswa["hutang_perpustakaan"] == false && $sisa_uang_akhir >= 0);

// --- OUTPUT HASIL ---
echo "=== HASIL PENUGASAN CHEVALIER ===\n";
echo "Nama: " . $mahasiswa["nama"] . "\n";
echo "Total Tagihan: Rp " . number_format($total_tagihan) . "\n";
echo "Sisa Uang Akhir: Rp " . number_format($sisa_uang_akhir) . "\n";
echo "Status Keuangan: " . $status_keuangan . "\n";
echo "Status Validasi Akademik: " . ($is_lolos ? "LOLOS KRS" : "GAGAL KRS") . "\n";
?>