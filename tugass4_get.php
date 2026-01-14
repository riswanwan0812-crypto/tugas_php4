<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Penerimaan Mahasantri</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 60px 0;
            color: #2c3e50;
        }

        .container {
            width: 720px;
            margin: auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        /* ===== HEADER ===== */
        .header {
            background: #1f2d3d;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .header p {
            margin-top: 6px;
            font-size: 13px;
            opacity: 0.85;
        }

        /* ===== BODY ===== */
        .content {
            padding: 35px 40px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: #1f2d3d;
            margin-bottom: 20px;
            border-left: 4px solid #1f2d3d;
            padding-left: 10px;
        }

        label {
            font-size: 13px;
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 11px 12px;
            border-radius: 8px;
            border: 1px solid #ccd6e0;
            font-size: 14px;
            margin-bottom: 18px;
            transition: all 0.25s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #1f2d3d;
            box-shadow: 0 0 0 3px rgba(31,45,61,0.15);
        }

        textarea {
            resize: none;
        }

        .radio-group {
            margin-bottom: 20px;
        }

        .radio-group label {
            margin-right: 25px;
            font-weight: 400;
            cursor: pointer;
        }

        /* ===== BUTTON ===== */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #1f2d3d;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: #16202b;
            transform: translateY(-2px);
        }

        /* ===== RESULT ===== */
        .result {
            margin-top: 35px;
            padding: 30px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e1e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table th {
            text-align: left;
            padding: 12px;
            width: 35%;
            background: #e9eef4;
            font-weight: 500;
        }

        table td {
            padding: 12px;
            background: #ffffff;
        }

        table tr:not(:last-child) th,
        table tr:not(:last-child) td {
            border-bottom: 1px solid #dde3ea;
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 18px;
            font-size: 12px;
            background: #f1f4f8;
            color: #6c7a89;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>SISTEM PENERIMAAN MAHASANTRI</h1>
        <p>Formulir Resmi Pendaftaran Mahasantri Baru</p>
    </div>

    <div class="content">

        <div class="section-title">Data Mahasantri</div>

        <form method="GET">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>

            <label>NIM</label>
            <input type="text" name="nim" required>

            <label>Jenis Kelamin</label>
            <div class="radio-group">
                <label><input type="radio" name="jk" value="Laki-laki" required> Laki-laki</label>
                <label><input type="radio" name="jk" value="Perempuan"> Perempuan</label>
            </div>

            <label>Program Studi</label>
            <select name="prodi" required>
                <option value="">-- Pilih Program Studi --</option>
                <option value="Pengembangan Perangkat Lunak">Pengembangan Perangkat Lunak</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
            </select>

            <label>Hobi</label>
            <input type="text" name="hobi">

            <label>Alamat</label>
            <textarea name="alamat" rows="3"></textarea>

            <button class="btn-submit" type="submit" name="daftar">
                SIMPAN DATA MAHASANTRI
            </button>
        </form>

        <?php if (isset($_GET['daftar'])) { ?>
            <div class="result">
                <div class="section-title">Data Terdaftar</div>
                <table>
                    <tr><th>Nama Lengkap</th><td><?= htmlspecialchars($_GET['nama']) ?></td></tr>
                    <tr><th>NIM</th><td><?= htmlspecialchars($_GET['nim']) ?></td></tr>
                    <tr><th>Jenis Kelamin</th><td><?= htmlspecialchars($_GET['jk']) ?></td></tr>
                    <tr><th>Program Studi</th><td><?= htmlspecialchars($_GET['prodi']) ?></td></tr>
                    <tr><th>Hobi</th><td><?= htmlspecialchars($_GET['hobi']) ?></td></tr>
                    <tr><th>Alamat</th><td><?= htmlspecialchars($_GET['alamat']) ?></td></tr>
                </table>
            </div>
        <?php } ?>

    </div>

    <div class="footer">
        © <?= date('Y') ?> Sistem Informasi Akademik • Pengembangan Perangkat Lunak
    </div>

</div>

</body>
</html>
