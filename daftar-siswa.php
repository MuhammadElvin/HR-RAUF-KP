<?php
include 'config.php';

if(isset($_POST['daftar'])){

    $no = 'PPDB'.time();

    // Sanitasi semua input
    $fields = [
        'nisn','nama_lengkap','nama_panggilan','jenis_kelamin',
        'tempat_lahir','tanggal_lahir','anak_ke','jumlah_saudara',
        'status_ayah','status_ibu','status_anak',
        'nama_sekolah','alamat_sekolah','whatsapp',
        'nik_ayah','nama_ayah','ttl_ayah','alamat_ayah','pendidikan_ayah','pekerjaan_ayah','wa_ayah',
        'nik_ibu','nama_ibu','ttl_ibu','alamat_ibu','pendidikan_ibu','pekerjaan_ibu','wa_ibu',
        'nik_wali','nama_wali','ttl_wali','alamat_wali','pendidikan_wali','pekerjaan_wali','wa_wali',
        'penghasilan','penghasilan_wali','spp'
    ];

    $safe = [];
    foreach($fields as $f){
        $safe[$f] = mysqli_real_escape_string($connect, $_POST[$f] ?? '');
    }

    $result = mysqli_query($connect, "INSERT INTO calon_siswa(
        no_pendaftaran,
        nisn, nama_lengkap, nama_panggilan, jenis_kelamin,
        tempat_lahir, tanggal_lahir, anak_ke, jumlah_saudara,
        status_ayah, status_ibu, status_anak,
        nama_sekolah, alamat_sekolah, whatsapp,
        nik_ayah, nama_ayah, ttl_ayah, alamat_ayah, pendidikan_ayah, pekerjaan_ayah, wa_ayah,
        nik_ibu, nama_ibu, ttl_ibu, alamat_ibu, pendidikan_ibu, pekerjaan_ibu, wa_ibu,
        nik_wali, nama_wali, ttl_wali, alamat_wali, pendidikan_wali, pekerjaan_wali, wa_wali,
        penghasilan, penghasilan_wali, spp
    ) VALUES (
        '$no',
        '{$safe['nisn']}', '{$safe['nama_lengkap']}', '{$safe['nama_panggilan']}', '{$safe['jenis_kelamin']}',
        '{$safe['tempat_lahir']}', '{$safe['tanggal_lahir']}', '{$safe['anak_ke']}', '{$safe['jumlah_saudara']}',
        '{$safe['status_ayah']}', '{$safe['status_ibu']}', '{$safe['status_anak']}',
        '{$safe['nama_sekolah']}', '{$safe['alamat_sekolah']}', '{$safe['whatsapp']}',
        '{$safe['nik_ayah']}', '{$safe['nama_ayah']}', '{$safe['ttl_ayah']}', '{$safe['alamat_ayah']}', '{$safe['pendidikan_ayah']}', '{$safe['pekerjaan_ayah']}', '{$safe['wa_ayah']}',
        '{$safe['nik_ibu']}', '{$safe['nama_ibu']}', '{$safe['ttl_ibu']}', '{$safe['alamat_ibu']}', '{$safe['pendidikan_ibu']}', '{$safe['pekerjaan_ibu']}', '{$safe['wa_ibu']}',
        '{$safe['nik_wali']}', '{$safe['nama_wali']}', '{$safe['ttl_wali']}', '{$safe['alamat_wali']}', '{$safe['pendidikan_wali']}', '{$safe['pekerjaan_wali']}', '{$safe['wa_wali']}',
        '{$safe['penghasilan']}', '{$safe['penghasilan_wali']}', '{$safe['spp']}'
    )");

    if($result){
        echo "
        <script>
        alert('Pendaftaran berhasil! Nomor pendaftaran Anda: $no');
        window.location='download-formulir.php?no=$no';
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.\\n" . mysqli_error($connect) . "');
        history.back();
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PPDB HR.RAUF ISLAMIC SCHOOL </title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Poppins', sans-serif;
    background: #f1f5f9;
    padding: 30px 20px;
}

.form-box {
    max-width: 960px;
    margin: auto;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 24px rgba(0,0,0,.10);
    overflow: hidden;
}

/* ── Header ── */
.form-header {
    background: #2f3192;
    color: #fff;
    padding: 24px 36px;
    display: flex;
    align-items: center;
    gap: 20px;
}
.form-header img { width: 70px; }
.form-header .hd-text h1 { font-size: 22px; font-weight: 700; }
.form-header .hd-text p  { font-size: 11px; opacity: .85; margin-top: 2px; }

/* ── Progress Steps ── */
.progress {
    display: flex;
    background: #eef2ff;
    border-bottom: 2px solid #e0e7ff;
}
.progress-item {
    flex: 1;
    text-align: center;
    padding: 14px 8px;
    font-size: 12px;
    font-weight: 600;
    color: #94a3b8;
    cursor: default;
    position: relative;
    transition: background .2s;
}
.progress-item.active {
    color: #2f3192;
    background: #fff;
    border-bottom: 3px solid #2f3192;
}
.progress-item.done {
    color: #22c55e;
    background: #f0fdf4;
}
.progress-item span {
    display: inline-block;
    width: 24px; height: 24px;
    border-radius: 50%;
    background: #cbd5e1;
    color: #fff;
    line-height: 24px;
    margin-right: 6px;
    font-size: 12px;
}
.progress-item.active span { background: #2f3192; }
.progress-item.done span  { background: #22c55e; }

/* ── Step content ── */
.step { display: none; padding: 28px 36px; }
.step.active { display: block; }

.section-title {
    font-size: 15px;
    font-weight: 700;
    color: #2f3192;
    border-left: 4px solid #2f3192;
    padding-left: 10px;
    margin-bottom: 18px;
    margin-top: 10px;
}
.section-sub {
    font-size: 13px;
    color: #64748b;
    font-style: italic;
    margin-bottom: 16px;
}

/* ── Grid ── */
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
.col-span-2 { grid-column: span 2; }

/* ── Form controls ── */
.field { display: flex; flex-direction: column; gap: 5px; }
.field label { font-size: 12px; font-weight: 600; color: #475569; }
.field input,
.field select,
.field textarea {
    padding: 10px 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 13px;
    font-family: inherit;
    transition: border .2s;
    width: 100%;
}
.field input:focus,
.field select:focus,
.field textarea:focus {
    outline: none;
    border-color: #2f3192;
    box-shadow: 0 0 0 3px rgba(47,49,146,.08);
}
.field textarea { resize: vertical; min-height: 70px; }

/* ── Radio / Checkbox group ── */
.radio-group { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 4px; }
.radio-group label {
    display: flex; align-items: center; gap: 6px;
    font-size: 13px; font-weight: 400; color: #334155; cursor: pointer;
}
.radio-group input[type="radio"] { width: auto; }

/* ── Wali toggle ── */
.wali-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 20px;
    cursor: pointer;
}
.wali-toggle input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; }
.wali-toggle span { font-size: 13px; font-weight: 600; color: #334155; }
#wali-section { display: none; }
#wali-section.show { display: block; }

/* ── Parent table ── */
.parent-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
.parent-table th {
    background: #eef2ff;
    color: #2f3192;
    font-size: 13px;
    padding: 10px 12px;
    border: 1.5px solid #e2e8f0;
    text-align: left;
}
.parent-table td {
    border: 1.5px solid #e2e8f0;
    padding: 8px 10px;
    vertical-align: top;
}
.parent-table td input,
.parent-table td select,
.parent-table td textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 12px;
    font-family: inherit;
}
.parent-table td input:focus,
.parent-table td select:focus,
.parent-table td textarea:focus {
    outline: none;
    border-color: #2f3192;
}
.parent-table td textarea { resize: vertical; min-height: 55px; }

/* ── Penghasilan checkbox ── */
.check-group { display: flex; flex-direction: column; gap: 8px; }
.check-group label {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; color: #334155;
    padding: 8px 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    transition: border .2s, background .2s;
}
.check-group label:has(input:checked) {
    border-color: #2f3192;
    background: #eef2ff;
    color: #2f3192;
    font-weight: 600;
}
.check-group input[type="radio"] { width: auto; }

/* ── Buttons ── */
.btn-row { display: flex; gap: 12px; margin-top: 28px; justify-content: flex-end; }
.btn {
    padding: 12px 28px;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: opacity .2s, transform .1s;
}
.btn:active { transform: scale(.97); }
.btn-primary { background: #2f3192; color: #fff; }
.btn-primary:hover { opacity: .9; }
.btn-secondary { background: #e2e8f0; color: #334155; }
.btn-secondary:hover { background: #cbd5e1; }
.btn-success { background: #16a34a; color: #fff; }
.btn-success:hover { opacity: .9; }

/* ── Divider ── */
.divider { border: none; border-top: 1.5px solid #f1f5f9; margin: 24px 0; }

@media(max-width:640px){
    .grid-2, .grid-3 { grid-template-columns: 1fr; }
    .col-span-2 { grid-column: span 1; }
    .form-header { flex-direction: column; text-align: center; }
    .step { padding: 20px 16px; }
}
</style>
</head>
<body>

<div class="form-box">

    <div class="form-header">
        <img src="hr rauf.png" alt="Logo PKBM HR. RAUF" onerror="this.style.display='none'">
        <div class="hd-text">
            <h1>HR.RAUF ISLAMIC SCHOOL</h1>
            <p>Formulir Pendaftaran Siswa Baru  </p>
            <p>Yayasan Nafsiah Ridwan Zahari &bull; Izin Operasional : 423.8/18-DPMPTSP/OL/2023</p>
        </div>
    </div>

    <!-- Progress bar -->
    <div class="progress">
        <div class="progress-item active" id="prog1">
            <span>1</span> Identitas Siswa
        </div>
        <div class="progress-item" id="prog2">
            <span>2</span> Orang Tua
        </div>
        <div class="progress-item" id="prog3">
            <span>3</span> Data Wali &amp; SPP
        </div>
    </div>

    <form method="POST" id="mainForm">

        <!-- ════════════════ STEP 1: Identitas Siswa ════════════════ -->
        <div class="step active" id="step1">

            <div class="section-title">A. Identitas Siswa <span style="font-style:italic;font-weight:400;font-size:13px;">(mohon diisi sesuai KK)</span></div>

            <div class="grid-2">
                <div class="field">
                    <label>NISN</label>
                    <input type="text" name="nisn" placeholder="Nomor Induk Siswa Nasional">
                </div>
                <div class="field">
                    <label>Nama Lengkap <span style="color:red">*</span></label>
                    <input type="text" name="nama_lengkap" placeholder="Nama sesuai KK" required>
                </div>
                <div class="field">
                    <label>Nama Panggilan</label>
                    <input type="text" name="nama_panggilan" placeholder="Nama panggilan">
                </div>
                <div class="field">
                    <label>Jenis Kelamin <span style="color:red">*</span></label>
                    <select name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="field">
                    <label>Tempat Lahir <span style="color:red">*</span></label>
                    <input type="text" name="tempat_lahir" placeholder="Kota tempat lahir" required>
                </div>
                <div class="field">
                    <label>Tanggal Lahir <span style="color:red">*</span></label>
                    <input type="date" name="tanggal_lahir" required>
                </div>
                <div class="field">
                    <label>Anak Ke</label>
                    <input type="number" name="anak_ke" placeholder="Contoh: 1" min="1">
                </div>
                <div class="field">
                    <label>Jumlah Saudara (termasuk diri sendiri)</label>
                    <input type="number" name="jumlah_saudara" placeholder="Contoh: 3" min="1">
                </div>
            </div>

            <hr class="divider">

            <div class="grid-2" style="margin-bottom:14px;">
                <div class="field">
                    <label>Status Ayah</label>
                    <div class="radio-group">
                        <label><input type="radio" name="status_ayah" value="Masih hidup" checked> Masih hidup</label>
                        <label><input type="radio" name="status_ayah" value="Sudah meninggal"> Sudah meninggal</label>
                    </div>
                </div>
                <div class="field">
                    <label>Status Ibu</label>
                    <div class="radio-group">
                        <label><input type="radio" name="status_ibu" value="Masih hidup" checked> Masih hidup</label>
                        <label><input type="radio" name="status_ibu" value="Sudah meninggal"> Sudah meninggal</label>
                    </div>
                </div>
            </div>

            <div class="field" style="margin-bottom:14px;">
                <label>Status Anak</label>
                <div class="radio-group">
                    <label><input type="radio" name="status_anak" value="Tanggungan orang tua" checked> Tanggungan orang tua</label>
                    <label><input type="radio" name="status_anak" value="Tanggungan wali"> Tanggungan wali</label>
                </div>
            </div>

            <hr class="divider">

            <div class="grid-2">
                <div class="field">
                    <label>Nama Sekolah Asal</label>
                    <input type="text" name="nama_sekolah" placeholder="Nama sekolah asal">
                </div>
                <div class="field">
                    <label>Alamat Sekolah Asal</label>
                    <input type="text" name="alamat_sekolah" placeholder="Alamat sekolah asal">
                </div>
                <div class="field col-span-2">
                    <label>Nomor WhatsApp yang bisa dihubungi <span style="font-style:italic;color:#64748b;">(untuk komunikasi &amp; join grup)</span></label>
                    <input type="text" name="whatsapp" placeholder="Contoh: 08123456789">
                </div>
            </div>

            <div class="btn-row">
                <button type="button" class="btn btn-primary" onclick="nextStep(1)">
                    Berikutnya &rarr;
                </button>
            </div>

        </div>

        <!-- ════════════════ STEP 2: Identitas Orang Tua ════════════════ -->
        <div class="step" id="step2">

            <div class="section-title">B. Identitas Orang Tua <span style="font-style:italic;font-weight:400;font-size:13px;">(mohon diisi sesuai KK)</span></div>
            <p class="section-sub">Jika siswa ditanggung selain orangtua, bisa diisikan dengan wali yang menanggung</p>

            <div style="overflow-x:auto;">
            <table class="parent-table">
                <thead>
                    <tr>
                        <th width="180">Keterangan</th>
                        <th>a. Ayah</th>
                        <th>b. Ibu</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>NIK</strong></td>
                        <td><input type="text" name="nik_ayah" placeholder="NIK Ayah" maxlength="16"></td>
                        <td><input type="text" name="nik_ibu" placeholder="NIK Ibu" maxlength="16"></td>
                    </tr>
                    <tr>
                        <td><strong>Nama</strong></td>
                        <td><input type="text" name="nama_ayah" placeholder="Nama lengkap ayah"></td>
                        <td><input type="text" name="nama_ibu" placeholder="Nama lengkap ibu"></td>
                    </tr>
                    <tr>
                        <td><strong>Tempat, Tanggal Lahir</strong></td>
                        <td><input type="text" name="ttl_ayah" placeholder="Contoh: Jakarta, 01-01-1980"></td>
                        <td><input type="text" name="ttl_ibu" placeholder="Contoh: Jakarta, 01-01-1982"></td>
                    </tr>
                    <tr>
                        <td><strong>Alamat Rumah</strong></td>
                        <td><textarea name="alamat_ayah" placeholder="Alamat rumah ayah"></textarea></td>
                        <td><textarea name="alamat_ibu" placeholder="Alamat rumah ibu"></textarea></td>
                    </tr>
                    <tr>
                        <td><strong>Pendidikan Terakhir</strong></td>
                        <td>
                            <select name="pendidikan_ayah">
                                <option value="">-- Pilih --</option>
                                <option>SD/Sederajat</option>
                                <option>SMP/Sederajat</option>
                                <option>SMA/Sederajat</option>
                                <option>D3</option>
                                <option>S1</option>
                                <option>S2</option>
                                <option>S3</option>
                            </select>
                        </td>
                        <td>
                            <select name="pendidikan_ibu">
                                <option value="">-- Pilih --</option>
                                <option>SD/Sederajat</option>
                                <option>SMP/Sederajat</option>
                                <option>SMA/Sederajat</option>
                                <option>D3</option>
                                <option>S1</option>
                                <option>S2</option>
                                <option>S3</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Pekerjaan</strong></td>
                        <td><input type="text" name="pekerjaan_ayah" placeholder="Pekerjaan ayah"></td>
                        <td><input type="text" name="pekerjaan_ibu" placeholder="Pekerjaan ibu"></td>
                    </tr>
                    <tr>
                        <td><strong>Nomor WA</strong></td>
                        <td><input type="text" name="wa_ayah" placeholder="No. WA ayah"></td>
                        <td><input type="text" name="wa_ibu" placeholder="No. WA ibu"></td>
                    </tr>
                </tbody>
            </table>
            </div>

            <div class="btn-row">
                <button type="button" class="btn btn-secondary" onclick="prevStep(2)">&larr; Kembali</button>
                <button type="button" class="btn btn-primary" onclick="nextStep(2)">Berikutnya &rarr;</button>
            </div>

        </div>

        <!-- ════════════════ STEP 3: Wali & SPP ════════════════ -->
        <div class="step" id="step3">

            <!-- Wali -->
            <label class="wali-toggle" for="cb_wali">
                <input type="checkbox" id="cb_wali" onchange="toggleWali(this)">
                <span>Siswa ditanggung oleh Wali (bukan orangtua) — centang untuk mengisi data wali</span>
            </label>

            <div id="wali-section">
                <div class="section-title">Data Wali</div>

                <div class="grid-2" style="margin-bottom:14px;">
                    <div class="field">
                        <label>NIK Wali</label>
                        <input type="text" name="nik_wali" placeholder="NIK Wali" maxlength="16">
                    </div>
                    <div class="field">
                        <label>Nama Wali</label>
                        <input type="text" name="nama_wali" placeholder="Nama lengkap wali">
                    </div>
                    <div class="field">
                        <label>Tempat, Tanggal Lahir Wali</label>
                        <input type="text" name="ttl_wali" placeholder="Contoh: Jakarta, 01-01-1975">
                    </div>
                    <div class="field">
                        <label>Nomor WA Wali</label>
                        <input type="text" name="wa_wali" placeholder="No. WA wali">
                    </div>
                    <div class="field col-span-2">
                        <label>Alamat Rumah Wali</label>
                        <textarea name="alamat_wali" placeholder="Alamat rumah wali"></textarea>
                    </div>
                    <div class="field">
                        <label>Pendidikan Terakhir Wali</label>
                        <select name="pendidikan_wali">
                            <option value="">-- Pilih --</option>
                            <option>SD/Sederajat</option>
                            <option>SMP/Sederajat</option>
                            <option>SMA/Sederajat</option>
                            <option>D3</option>
                            <option>S1</option>
                            <option>S2</option>
                            <option>S3</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Pekerjaan Wali</label>
                        <input type="text" name="pekerjaan_wali" placeholder="Pekerjaan wali">
                    </div>
                </div>

                <hr class="divider">

                <div class="section-title">Penghasilan &amp; SPP Wali</div>
                <div class="grid-2">
                    <div class="field">
                        <label>Penghasilan Tetap Wali per Bulan</label>
                        <div class="check-group">
                            <label><input type="radio" name="penghasilan_wali" value="< 3 juta"> Di bawah Rp 3.000.000,-</label>
                            <label><input type="radio" name="penghasilan_wali" value="3 - 5 juta"> Rp 3.000.000,- s/d Rp 5.000.000,-</label>
                            <label><input type="radio" name="penghasilan_wali" value="5 - 10 juta"> Rp 5.000.000,- s/d Rp 10.000.000,-</label>
                            <label><input type="radio" name="penghasilan_wali" value="> 10 juta"> Di atas Rp 10.000.000,-</label>
                        </div>
                    </div>
                </div>
                <hr class="divider">
            </div>

            <!-- Penghasilan Ortu -->
            <div class="section-title">C. Penghasilan &amp; SPP</div>

            <div class="grid-2">
                <div class="field">
                    <label>Penghasilan Tetap Rumah Tangga (kedua orangtua) per Bulan</label>
                    <div class="check-group">
                        <label><input type="radio" name="penghasilan" value="< 3 juta" required> Di bawah Rp 3.000.000,-</label>
                        <label><input type="radio" name="penghasilan" value="3 - 5 juta"> Rp 3.000.000,- s/d Rp 5.000.000,-</label>
                        <label><input type="radio" name="penghasilan" value="5 - 10 juta"> Rp 5.000.000,- s/d Rp 10.000.000,-</label>
                        <label><input type="radio" name="penghasilan" value="> 10 juta"> Di atas Rp 10.000.000,-</label>
                    </div>
                </div>
                <div class="field">
                    <label>SPP yang Dibayarkan — SD (Paket A)</label>
                    <div class="check-group">
                        <label><input type="radio" name="spp" value="450000" required> Rp 450.000,-</label>
                        <label><input type="radio" name="spp" value="500000"> Rp 500.000,-</label>
                    </div>
                </div>
            </div>

            <div class="btn-row">
                <button type="button" class="btn btn-secondary" onclick="prevStep(3)">&larr; Kembali</button>
                <button type="submit" name="daftar" class="btn btn-success">&#10003; Daftar &amp; Download Formulir</button>
            </div>

        </div>

    </form>
</div>

<script>
function nextStep(current) {
    // Validasi field wajib di step saat ini
    const step = document.getElementById('step' + current);
    const required = step.querySelectorAll('[required]');
    let valid = true;
    required.forEach(function(el){
        if(!el.value){
            el.style.borderColor = '#ef4444';
            valid = false;
        } else {
            el.style.borderColor = '';
        }
    });
    if(!valid){
        alert('Mohon lengkapi field yang wajib diisi (*) terlebih dahulu.');
        return;
    }

    document.getElementById('step' + current).classList.remove('active');
    document.getElementById('step' + (current + 1)).classList.add('active');

    document.getElementById('prog' + current).classList.remove('active');
    document.getElementById('prog' + current).classList.add('done');
    document.getElementById('prog' + (current + 1)).classList.add('active');

    window.scrollTo({top: 0, behavior: 'smooth'});
}

function prevStep(current) {
    document.getElementById('step' + current).classList.remove('active');
    document.getElementById('step' + (current - 1)).classList.add('active');

    document.getElementById('prog' + current).classList.remove('active');
    document.getElementById('prog' + (current - 1)).classList.remove('done');
    document.getElementById('prog' + (current - 1)).classList.add('active');

    window.scrollTo({top: 0, behavior: 'smooth'});
}

function toggleWali(cb) {
    const section = document.getElementById('wali-section');
    if (cb.checked) {
        section.classList.add('show');
    } else {
        section.classList.remove('show');
        // Kosongkan input wali saat checkbox dilepas
        section.querySelectorAll('input, select, textarea').forEach(function(el){
            if(el.type === 'radio') el.checked = false;
            else el.value = '';
        });
    }
}
</script>
</body>
</html>