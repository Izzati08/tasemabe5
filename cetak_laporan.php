<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;

// Validasi hanya admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","koperasi_tasemabe");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

// Ambil data anggota
$result = mysqli_query($conn, "SELECT nomor_anggota, nama_lengkap, alamat, no_hp FROM anggota ORDER BY nomor_anggota ASC");

// Buat HTML laporan
$html = '
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
  h2 { text-align: center; margin-bottom: 20px; }
  table { border-collapse: collapse; width: 100%; }
  th, td { border: 1px solid #000; padding: 6px; }
  th { background: #f2f2f2; }
  .footer { text-align: right; margin-top: 20px; font-size: 11px; }
</style>

<h2>Laporan Anggota Koperasi Tasemabe</h2>
<table>
<thead>
<tr>
  <th>No Anggota</th>
  <th>Nama Lengkap</th>
  <th>Alamat</th>
  <th>No HP</th>
</tr>
</thead>
<tbody>';

if ($result && mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $html .= '<tr>
            <td>'.e($row['nomor_anggota']).'</td>
            <td>'.e($row['nama_lengkap']).'</td>
            <td>'.e($row['alamat']).'</td>
            <td>'.e($row['no_hp']).'</td>
        </tr>';
    }
} else {
    $html .= '<tr><td colspan="4" style="text-align:center;">Belum ada data anggota.</td></tr>';
}

$html .= '</tbody></table>
<p class="footer">Dicetak pada: '.date("d-m-Y H:i").'</p>';

// Inisialisasi Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// Atur ukuran kertas dan orientasi
$dompdf->setPaper('A4', 'portrait');

// Render PDF
$dompdf->render();

// Output ke browser
$dompdf->stream("laporan_anggota.pdf", ["Attachment" => false]);
exit;
