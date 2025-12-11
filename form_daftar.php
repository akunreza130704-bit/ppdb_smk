<?php include '../config/database.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran PPDB</title>

    <style>
        /* ====== Reset & Body ====== */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(to right, #e0f7fa, #f4f6f9);
            margin: 0;
            padding: 0;
        }

        /* ====== Container ====== */
        .container {
            width: 90%;
            max-width: 900px;
            background: #fff;
            margin: 40px auto;
            padding: 30px 35px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            transition: 0.3s;
        }

        .container:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        /* ====== Headings ====== */
        h2, h4 {
            color: #333;
            font-weight: 600;
            margin-bottom: 15px;
        }

        h2.text-center {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            color: #007bff;
        }

        /* ====== Labels & Inputs ====== */
        label {
            font-weight: 600;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: 0.3s;
            background: #fafafa;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0,123,255,0.2);
            background: #fff;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* ====== Grid System ====== */
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }

        .col-md-6 { width: 48%; }
        .col-md-3 { width: 23%; }
        .col-md-4 { width: 31%; }
        .col-md-8 { width: 65%; }
        .col-md-12 { width: 100%; }

        @media(max-width: 768px) {
            .col-md-6, .col-md-3, .col-md-4, .col-md-8 {
                width: 100%;
            }
        }

        hr {
            margin: 25px 0;
            border: 0.5px solid #ddd;
        }

        /* ====== Buttons ====== */
        .btn-primary {
            display: inline-block;
            background: linear-gradient(45deg, #007bff, #00bfff);
            border: none;
            padding: 14px 25px;
            font-size: 17px;
            border-radius: 10px;
            cursor: pointer;
            color: #fff;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 15px;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #0056d6, #0099e6);
            transform: translateY(-2px);
        }

        /* ====== File Upload ====== */
        input[type="file"] {
            border: 2px dashed #777;
            padding: 14px;
            background: #fafafa;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="file"]:hover {
            border-color: #007bff;
            background: #f0f8ff;
        }
    </style>

</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Formulir Pendaftaran PPDB</h2>
    <form action="proses_daftar.php" method="POST" enctype="multipart/form-data">

        <!-- DATA DIRI -->
        <h4>Data Diri</h4>
        <div class="row">
            <div class="col-md-6">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required>
            </div>

            <div class="col-md-6">
                <label>NISN</label>
                <input type="text" name="nisn" required>
            </div>

            <div class="col-md-6">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div class="col-md-3">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" required>
            </div>

            <div class="col-md-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" required>
            </div>

            <div class="col-md-4">
                <label>Agama</label>
                <select name="agama" required>
                    <option value="">Pilih</option>
                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Katolik</option>
                    <option>Hindu</option>
                    <option>Buddha</option>
                    <option>Konghucu</option>
                </select>
            </div>

            <div class="col-md-8">
                <label>Asal Sekolah</label>
                <input type="text" name="nama_sekolah" required>
            </div>

            <div class="col-md-12">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" required></textarea>
            </div>

            <div class="col-md-6">
                <label>No HP Siswa</label>
                <input type="text" name="no_hp" required>
            </div>
        </div>

        <hr>

        <!-- DATA ORANG TUA -->
        <h4>Data Orang Tua</h4>
        <div class="row">
            <div class="col-md-6">
                <label>Nama Ayah</label>
                <input type="text" name="nama_ayah" required>
            </div>

            <div class="col-md-6">
                <label>Pekerjaan Ayah</label>
                <input type="text" name="pekerjaan_ayah" required>
            </div>

            <div class="col-md-6">
                <label>Nama Ibu</label>
                <input type="text" name="nama_ibu" required>
            </div>

            <div class="col-md-6">
                <label>Pekerjaan Ibu</label>
                <input type="text" name="pekerjaan_ibu" required>
            </div>

            <div class="col-md-6">
                <label>Nomor HP Orang Tua</label>
                <input type="text" name="no_hp_ortu" required>
            </div>
        </div>

        <hr>

        <!-- UPLOAD BERKAS -->
        <h4>Upload Berkas (PDF/JPG)</h4>
        <div class="row">
            <div class="col-md-6">
                <label>Foto 3x4</label>
                <input type="file" name="foto" required>
            </div>

            <div class="col-md-6">
                <label>Kartu Keluarga</label>
                <input type="file" name="kk" required>
            </div>

            <div class="col-md-6">
                <label>Ijazah / SKL</label>
                <input type="file" name="ijazah" required>
            </div>

            <div class="col-md-6">
                <label>Raport</label>
                <input type="file" name="raport" required>
            </div>
        </div>

        <button type="submit" class="btn-primary">Kirim Pendaftaran</button>

    </form>
</div>

</body>
</html>
