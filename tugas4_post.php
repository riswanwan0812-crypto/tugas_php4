<?php
// ================================
// PROSES DATA (METHOD POST)
// ================================
$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST');

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

$grade = null;
$status = null;

if ($submitted) {
    $nilai = (int)($_POST['nilai'] ?? 0);

    if ($nilai >= 85) {
        $grade = 'A (Sangat Baik)';
    } elseif ($nilai >= 75) {
        $grade = 'B (Baik)';
    } elseif ($nilai >= 65) {
        $grade = 'C (Cukup)';
    } elseif ($nilai >= 50) {
        $grade = 'D (Lulus)';
    } else {
        $grade = 'E (Tidak Lulus)';
    }

    $status = ($nilai >= 50)
        ? 'LULUS ✅'
        : 'TIDAK LULUS ❌';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Penilaian Mahasantri</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, #1f2937, #020617);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #e5e7eb;
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: #020617;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.8);
            border: 1px solid #1f2937;
        }
        h1 {
            text-align: center;
            margin-bottom: 8px;
            color: #38bdf8;
        }
        .subtitle {
            text-align: center;
            font-size: 14px;
            margin-bottom: 28px;
            color: #9ca3af;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #cbd5f5;
        }
        input, select {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #1f2937;
            background: #020617;
            color: #e5e7eb;
        }
        button {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #0ea5e9, #38bdf8);
            color: #020617;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        .result {
            margin-top: 30px;
            background: #020617;
            border-radius: 12px;
            padding: 20px;
            border-left: 4px solid #38bdf8;
        }
        .lulus { color: #22c55e; font-weight: bold; }
        .tidak-lulus { color: #ef4444; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h1>Penilaian Mahasantri</h1>
    <div class="subtitle">Form Input Nilai Akademik</div>

    <form method="post">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required value="<?= e($_POST['username'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Mata Kuliah</label>
            <select name="matkul" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <option value="Pemrograman Web">Pemrograman Web</option>
                <option value="Basis Data">Basis Data</option>
                <option value="Algoritma">Algoritma</option>
                <option value="Struktur Data">Struktur Data</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nilai</label>
            <input type="number" name="nilai" min="0" max="100" required value="<?= e($_POST['nilai'] ?? '') ?>">
        </div>

        <button type="submit">Proses Nilai</button>
    </form>

    <?php if ($submitted): ?>
        <div class="result">
            <p><strong>Username:</strong> <?= e($_POST['username']) ?></p>
            <p><strong>Mata Kuliah:</strong> <?= e($_POST['matkul']) ?></p>
            <p><strong>Nilai:</strong> <?= e($_POST['nilai']) ?></p>
            <p><strong>Grade:</strong> <?= $grade ?></p>
            <p><strong>Status:</strong> 
                <span class="<?= ($status === 'LULUS ✅') ? 'lulus' : 'tidak-lulus' ?>">
                    <?= $status ?>
                </span>
            </p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
