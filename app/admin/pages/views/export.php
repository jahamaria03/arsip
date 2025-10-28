<?php
include "../../config/koneksi.php";

// Menggunakan library PhpSpreadsheet
require_once "../composer/composer/vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Border; // Import class Border untuk mengatur gaya border

// Query data dari tabel hasil_wp
$query = mysqli_query($koneksi, "SELECT * FROM hasil_wp");

// Membuat objek Spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Menambahkan header kolom dengan format teks bold dan garis border
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Nama Alternatif');
$sheet->setCellValue('C1', 'Mipa');
$sheet->setCellValue('D1', 'IIS');
$sheet->setCellValue('E1', 'Babu');
$sheet->setCellValue('F1', 'PEMINATAN');

$headerStyle = [
    'font' => [
        'bold' => true,
    ],
    'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN, // Mengatur gaya border menjadi tipis
        ],
    ],
];
$sheet->getStyle('A1:F1')->applyFromArray($headerStyle);

// Menambahkan data dari query ke dalam file Excel
$no = 2;
while ($row = mysqli_fetch_assoc($query)) {
    $mipa = number_format($row['MIPA'], 2);
    $iis = number_format($row['IIS'], 2);
    $babu = number_format($row['BABU'], 2);
    $peminatan = '';

    // Mencari nilai terbesar
    $nilai_terbesar = max($mipa, $iis, $babu);

    if ($nilai_terbesar == $mipa) {
        $peminatan = 'MIPA';
    } elseif ($nilai_terbesar == $iis) {
        $peminatan = 'IIS';
    } elseif ($nilai_terbesar == $babu) {
        $peminatan = 'BABU';
    }

    $sheet->setCellValue('A' . $no, $no - 1);
    $sheet->setCellValue('B' . $no, $row['id_alternatif']);
    $sheet->setCellValue('C' . $no, $mipa);
    $sheet->setCellValue('D' . $no, $iis);
    $sheet->setCellValue('E' . $no, $babu);
    $sheet->setCellValue('F' . $no, $peminatan);

    $no++;
}

// Mengatur lebar kolom
$sheet->getColumnDimension('A')->setWidth(5);
$sheet->getColumnDimension('B')->setWidth(90);
$sheet->getColumnDimension('C')->setWidth(10);
$sheet->getColumnDimension('D')->setWidth(10);
$sheet->getColumnDimension('E')->setWidth(10);
$sheet->getColumnDimension('F')->setWidth(15);

// Mengatur gaya border pada seluruh sel data
$dataStyle = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A1:F' . ($no - 1))->applyFromArray($dataStyle);

// Membuat objek Writer baru dan menulis data ke file Excel
$writer = new Xlsx($spreadsheet);
$writer->save('C:/xampp/htdocs/SPK_WP/EXCEL/DATA PEMINATAN SMA NEGRI 3.xlsx');

// Menampilkan pesan
echo "<script>alert('Data berhasil di download')</script>";

// Kembali ke halaman view data balita
echo "<script>window.location.href='home.php?module=pages/views/v_hasilwp'</script>";

// Menutup koneksi mysqli
$koneksi->close();
