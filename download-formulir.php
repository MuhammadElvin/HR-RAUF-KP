<?php

require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

include 'config.php';

if(!isset($_GET['no'])){
    die('Nomor pendaftaran tidak ditemukan');
}

$no = $_GET['no'];

$q = mysqli_query($connect,
    "SELECT * FROM calon_siswa WHERE no_pendaftaran='".mysqli_real_escape_string($connect,$no)."'"
);

$d = mysqli_fetch_assoc($q);

if(!$d){
    die('Data tidak ditemukan');
}

/* ── helpers ── */
function chk($val, $option){ return ($val === $option) ? '&#9746;' : '&#9744;'; }
function dot($val){ return $val ? htmlspecialchars($val) : ''; }

/* ── tanggal Indonesia ── */
setlocale(LC_TIME, 'id_ID.UTF-8','id_ID','Indonesian');
$bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
          'Juli','Agustus','September','Oktober','November','Desember'];
$tgl_now = date('d').' '.$bulan[(int)date('m')].' '.date('Y');

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>

* { box-sizing: border-box; }

body {
    font-family: Arial, sans-serif;
    margin: 22px 34px;
    color: #000;
    font-size: 12.5px;
    line-height: 1.4;
}

/* ── HEADER ── */
.header-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 6px;
}
.logo-cell { width: 105px; vertical-align: middle; }
.logo-cell img { width: 95px; }
.title-cell { text-align: center; vertical-align: middle; padding: 0 10px; }
.inst-name {
    font-size: 54px;
    font-weight: bold;
    color: #2f3192;
    line-height: 1;
    letter-spacing: -1px;
}
.inst-sub {
    font-size: 10.5px;
    margin-top: 6px;
    color: #111;
}
.garis {
    border-top: 3px solid #000;
    margin: 6px 0 10px 0;
}

/* ── JUDUL FORM ── */
.center { text-align: center; }
.judul-form {
    font-size: 17px;
    font-weight: bold;
    text-transform: uppercase;
}
.judul-sub {
    font-size: 14px;
    font-weight: bold;
}

/* ── PROGRAM ── */
.program-table {
    width: 100%;
    border-collapse: collapse;
    margin: 16px 0 10px 0;
}
.program-table td {
    padding: 2px 4px;
    vertical-align: middle;
    font-size: 12.5px;
}

/* ── NOMOR PENDAFTARAN ── */
.no-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
}
.no-table td {
    padding: 3px 4px;
    vertical-align: top;
}

/* ── SECTION TITLE ── */
.section-title {
    font-weight: bold;
    font-size: 13px;
    margin: 14px 0 8px 0;
    text-transform: uppercase;
}

/* ── DATA FORM ── */
.data-table {
    width: 100%;
    border-collapse: collapse;
}
.data-table td {
    padding: 5px 4px;
    vertical-align: top;
    font-size: 12.5px;
}
.label-col { width: 210px; }
.sep-col   { width: 18px; }
.value-col {
    border-bottom: 1px dotted #555;
    padding-bottom: 3px;
}

/* ── PARENT TABLE ── */
.parent-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 6px;
    margin-bottom: 10px;
}
.parent-table th,
.parent-table td {
    border: 1px solid #555;
    padding: 6px 8px;
    font-size: 12px;
    vertical-align: top;
}
.parent-table th {
    background: #f0f0f0;
    font-weight: bold;
    text-align: center;
}
.parent-table td:first-child {
    background: #fafafa;
    font-weight: 600;
    width: 175px;
}

/* ── SECTION C — PENGHASILAN ── */
.penghasilan-wrap {
    margin-top: 14px;
}
.penghasilan-title {
    font-weight: bold;
    font-size: 13px;
    margin-bottom: 8px;
    text-transform: uppercase;
}
.pg-grid {
    width: 100%;
    border-collapse: collapse;
}
.pg-grid td {
    vertical-align: top;
    padding: 0 8px 0 0;
    width: 50%;
}
.pg-sub { font-size: 12px; font-weight: 600; margin-bottom: 6px; }
.pg-row { display: block; margin-bottom: 4px; font-size: 12px; }

/* ── WALI SECTION ── */
.wali-table {
    width: 100%;
    border-collapse: collapse;
    margin: 8px 0;
}
.wali-table td {
    padding: 5px 4px;
    vertical-align: top;
    font-size: 12.5px;
}

/* ── FOOTER ── */
.footer {
    margin-top: 36px;
    width: 100%;
    border-collapse: collapse;
}
.footer td {
    vertical-align: top;
    font-size: 12.5px;
}
.ttd-box {
    text-align: center;
    width: 220px;
}
.ttd-space {
    height: 60px;
    border-bottom: 1px solid #000;
    margin: 0 20px;
}
.small { font-size: 11px; color: #444; }

</style>
</head>
<body>

<!-- ══════════════ HEADER ══════════════ -->
<table class="header-table">
<tr>
    <td class="logo-cell">
        <img src="'.str_replace('\\','/',__DIR__).'/hr rauf.png" alt="Logo">
    </td>
    <td class="title-cell">
        <div class="inst-name">PKBM HR. RAUF</div>
        <div class="inst-sub">
            Yayasan Nafsiah Ridwan Zahari Nomor AHU-0030924.AH.01.12.Tahun 2022 Tanggal 04 Oktober 2022
        </div>
        <div class="inst-sub">
            Izin Operasional PKBM Nomor : 423.8/18-DPMPTSP/OL/2023
        </div>
    </td>
</tr>
</table>

<div class="garis"></div>

<div class="center">
    <div class="judul-form">Formulir Pendaftaran Siswa Baru</div>
    <div class="judul-sub">PKBM HR. RAUF</div>
    <div class="judul-sub">Tahun Pelajaran 2026-2027</div>
</div>

<!-- Program -->
<table class="program-table">
<tr>
    <td width="110">PROGRAM</td>
    <td width="12">:</td>
    <td>SD TAHFIDZ AL QURAN HR. RAUF Paket A</td>
    <td width="28" style="font-size:16px;">&#9744;</td>
</tr>
</table>

<!-- No Pendaftaran -->
<table class="no-table">
<tr>
    <td width="210"><strong>NO PENDAFTARAN</strong></td>
    <td width="18">:</td>
    <td>'.dot($d['no_pendaftaran']).'</td>
</tr>
</table>

<!-- ══════════════ A. IDENTITAS SISWA ══════════════ -->
<div class="section-title">A. Identitas Siswa <span style="font-style:italic;font-weight:normal;font-size:12px;">(mohon diisi sesuai KK)</span></div>

<table class="data-table">
<tr>
    <td class="label-col">NISN</td>
    <td class="sep-col">:</td>
    <td class="value-col">'.dot($d['nisn']).'</td>
</tr>
<tr>
    <td class="label-col">Nama Lengkap</td>
    <td class="sep-col">:</td>
    <td class="value-col">'.dot($d['nama_lengkap']).'</td>
</tr>
<tr>
    <td class="label-col">Nama Panggilan</td>
    <td class="sep-col">:</td>
    <td class="value-col">'.dot($d['nama_panggilan']).'</td>
</tr>
<tr>
    <td class="label-col">Jenis Kelamin</td>
    <td class="sep-col">:</td>
    <td class="value-col">'.dot($d['jenis_kelamin']).'</td>
</tr>
<tr>
    <td class="label-col">Tempat, Tanggal Lahir</td>
    <td class="sep-col">:</td>
    <td class="value-col">'.dot($d['tempat_lahir']).', '.dot($d['tanggal_lahir']).'</td>
</tr>
<tr>
    <td class="label-col">Anak Ke</td>
    <td class="sep-col">:</td>
    <td>'.dot($d['anak_ke']).' &nbsp;&nbsp; dari &nbsp;&nbsp; '.dot($d['jumlah_saudara']).' Saudara</td>
</tr>
<tr>
    <td class="label-col">Status Orang Tua</td>
    <td class="sep-col">:</td>
    <td>
        a. Ayah &nbsp;: '.dot($d['status_ayah']).'<br>
        b. Ibu &nbsp;&nbsp; : '.dot($d['status_ibu']).'
    </td>
</tr>
<tr>
    <td class="label-col">Status Anak</td>
    <td class="sep-col">:</td>
    <td class="value-col">'.dot($d['status_anak']).'</td>
</tr>
<tr>
    <td class="label-col">Sekolah Asal</td>
    <td class="sep-col">:</td>
    <td>
        a. Nama Sekolah &nbsp;&nbsp;: '.dot($d['nama_sekolah']).'<br>
        b. Alamat Sekolah : '.dot($d['alamat_sekolah']).'
    </td>
</tr>
<tr>
    <td class="label-col">Nomor WhatsApp <span style="font-style:italic;font-size:11px;">(komunikasi &amp; join grup)</span></td>
    <td class="sep-col">:</td>
    <td class="value-col">'.dot($d['whatsapp']).'</td>
</tr>
</table>

<!-- ══════════════ B. IDENTITAS ORANG TUA ══════════════ -->
<div class="section-title">B. Identitas Orang Tua/Wali <span style="font-style:italic;font-weight:normal;font-size:12px;">(mohon diisi sesuai KK)</span></div>
<p style="font-size:12px;font-style:italic;margin-bottom:8px;">
    (Jika siswa ditanggung selain orangtua, bisa diisikan dengan wali yang menanggung)
</p>

<table class="parent-table">
<thead>
<tr>
    <th>1. Orangtua</th>
    <th>a. Ayah</th>
    <th>b. Ibu</th>
</tr>
</thead>
<tbody>
<tr>
    <td>NIK</td>
    <td>'.dot($d['nik_ayah']).'</td>
    <td>'.dot($d['nik_ibu']).'</td>
</tr>
<tr>
    <td>Nama</td>
    <td>'.dot($d['nama_ayah']).'</td>
    <td>'.dot($d['nama_ibu']).'</td>
</tr>
<tr>
    <td>Tempat, Tanggal Lahir</td>
    <td>'.dot($d['ttl_ayah']).'</td>
    <td>'.dot($d['ttl_ibu']).'</td>
</tr>
<tr>
    <td>Alamat Rumah</td>
    <td>'.dot($d['alamat_ayah']).'</td>
    <td>'.dot($d['alamat_ibu']).'</td>
</tr>
<tr>
    <td>Pendidikan Terakhir</td>
    <td>'.dot($d['pendidikan_ayah']).'</td>
    <td>'.dot($d['pendidikan_ibu']).'</td>
</tr>
<tr>
    <td>Pekerjaan</td>
    <td>'.dot($d['pekerjaan_ayah']).'</td>
    <td>'.dot($d['pekerjaan_ibu']).'</td>
</tr>
<tr>
    <td>Nomor WA</td>
    <td>'.dot($d['wa_ayah']).'</td>
    <td>'.dot($d['wa_ibu']).'</td>
</tr>
</tbody>
</table>

';

/* ── DATA WALI (tampil hanya jika diisi) ── */
if(!empty($d['nama_wali'])){
$html .= '
<table class="parent-table" style="margin-top:12px;">
<thead>
<tr>
    <th colspan="2">2. Wali</th>
</tr>
</thead>
<tbody>
<tr>
    <td width="175">NIK</td>
    <td>'.dot($d['nik_wali']).'</td>
</tr>
<tr>
    <td>Nama</td>
    <td>'.dot($d['nama_wali']).'</td>
</tr>
<tr>
    <td>Tempat, Tanggal Lahir</td>
    <td>'.dot($d['ttl_wali']).'</td>
</tr>
<tr>
    <td>Alamat Rumah</td>
    <td>'.dot($d['alamat_wali']).'</td>
</tr>
<tr>
    <td>Pendidikan Terakhir</td>
    <td>'.dot($d['pendidikan_wali']).'</td>
</tr>
<tr>
    <td>Pekerjaan</td>
    <td>'.dot($d['pekerjaan_wali']).'</td>
</tr>
<tr>
    <td>Nomor WA</td>
    <td>'.dot($d['wa_wali']).'</td>
</tr>
</tbody>
</table>
';
}

/* ── SECTION C — PENGHASILAN & SPP ── */
$html .= '

<div class="penghasilan-wrap">
<div class="penghasilan-title">C. Jumlah Penghasilan Tetap Rumah Tangga (kedua orangtua) setiap bulannya dan biaya SPP</div>

<table class="pg-grid">
<tr>
<td>
    <div class="pg-sub">1. Penghasilan orangtua</div>
    <span class="pg-row">'.chk($d['penghasilan'],'< 3 juta').' &nbsp; Di bawah Rp 3.000.000,-</span>
    <span class="pg-row">'.chk($d['penghasilan'],'3 - 5 juta').' &nbsp; Rp 3.000.000,- s/d Rp 5.000.000,-</span>
    <span class="pg-row">'.chk($d['penghasilan'],'5 - 10 juta').' &nbsp; Rp 5.000.000,- s/d Rp 10.000.000,-</span>
    <span class="pg-row">'.chk($d['penghasilan'],'> 10 juta').' &nbsp; Di atas Rp 10.000.000,-</span>
</td>
<td>
    <div class="pg-sub">2. SPP yang dibayarkan — SD (Paket A)</div>
    <span class="pg-row">'.chk($d['spp'],'450000').' &nbsp; Rp 450.000,-</span>
    <span class="pg-row">'.chk($d['spp'],'500000').' &nbsp; Rp 500.000,-</span>
</td>
</tr>
</table>

</div>
';

/* ── SECTION WALI PENGHASILAN (jika ada wali) ── */
if(!empty($d['nama_wali'])){
$html .= '
<div class="penghasilan-wrap" style="margin-top:16px;">
<div class="penghasilan-title">B. Jumlah Penghasilan Tetap Rumah Tangga Wali setiap bulannya dan biaya SPP</div>

<table class="pg-grid">
<tr>
<td>
    <div class="pg-sub">1. Penghasilan Wali</div>
    <span class="pg-row">'.chk($d['penghasilan_wali'],'< 3 juta').' &nbsp; Di bawah Rp 3.000.000,-</span>
    <span class="pg-row">'.chk($d['penghasilan_wali'],'3 - 5 juta').' &nbsp; Rp 3.000.000,- s/d Rp 5.000.000,-</span>
    <span class="pg-row">'.chk($d['penghasilan_wali'],'5 - 10 juta').' &nbsp; Rp 5.000.000,- s/d Rp 10.000.000,-</span>
    <span class="pg-row">'.chk($d['penghasilan_wali'],'> 10 juta').' &nbsp; Di atas Rp 10.000.000,-</span>
</td>
<td>
    <div class="pg-sub">2. SPP yang dibayarkan — SD (Paket A)</div>
    <span class="pg-row">'.chk($d['spp'],'450000').' &nbsp; Rp 450.000,-</span>
    <span class="pg-row">'.chk($d['spp'],'500000').' &nbsp; Rp 500.000,-</span>
</td>
</tr>
</table>
</div>
';
}

/* ── FOOTER / TTD ── */
$html .= '

<table class="footer">
<tr>
    <td style="width:60%;">&nbsp;</td>
    <td class="ttd-box">
        Pondok Cabe Ilir, '.$tgl_now.'<br><br>
        Orangtua/Wali<br>
        <div class="ttd-space"></div>
        <br>
        <strong>( '.dot($d['nama_ayah'] ?: $d['nama_wali']).' )</strong>
    </td>
</tr>
</table>

</body>
</html>
';

/* ── RENDER DOMPDF ── */
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Arial');
$options->set('chroot', __DIR__);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('formulir-ppdb-'.$no.'.pdf', ['Attachment' => false]);