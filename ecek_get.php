<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penerimaan Mahasantri Baru</title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            margin: 0;
            padding: 40px 0;
        }

        .container {
            width: 650px;
            margin: auto;
            background: #ffffff;
            padding: 30px 35px;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            color: #1e3c72;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: 500;
            color: #333;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #2a5298;
            outline: none;
            box-shadow: 0 0 5px rgba(42,82,152,0.4);
        }

        textarea {
            resize: none;
        }

        .radio-group {
            margin-top: 8px;
        }

        .radio-group label {
            font-weight: 400;
            margin-right: 20px;
            cursor: pointer;
        }

        button {
            width: 100%;
            margin-top: 30px;
            padding: 12px;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        .divider {
            height: 2px;
            background: #eaeaea;
            margin: 30px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }

        table th,
        table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        table th {
            width: 35%;
            background: #f5f7fa;
            color: #333;
            text-align: left;
        }

        table tr:hover {
            background: #f9fbff;
        }

        .footer-note {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Penerimaan Mahasantri Baru</h2>

    <form method="GET" action="">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Jenis Kelamin</label>
        <div class="radio-group">
            <label>
                <input type="radio" name="jk" value="Laki-laki" required> Laki-laki
            </label>
            <label>
                <input type="radio" name="jk" value="Perempuan"> Perempuan
            </label>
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
        <textarea name="alamat" rows="4"></textarea>

        <button type="submit" name="daftar">Daftar Mahasantri</button>
    </form>

    <?php if (isset($_GET['daftar'])) { ?>
        <div class="divider"></div>

        <h2>Data Mahasantri Terdaftar</h2>

        <table>
            <tr>
                <th>Nama Lengkap</th>
                <td><?= htmlspecialchars($_GET['nama']) ?></td>
            </tr>
            <tr>
                <th>NIM</th>
                <td><?= htmlspecialchars($_GET['nim']) ?></td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td><?= htmlspecialchars($_GET['jk']) ?></td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td><?= htmlspecialchars($_GET['prodi']) ?></td>
            </tr>
            <tr>
                <th>Hobi</th>
                <td><?= htmlspecialchars($_GET['hobi']) ?></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td><?= htmlspecialchars($_GET['alamat']) ?></td>
            </tr>
        </table>
    <?php } ?>

    <div class="footer-note">
        Sistem Informasi Penerimaan Mahasantri © <?= date('Y') ?>
    </div>
</div>

</body>
</html>
