<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';
?>
}

if (!isset($_GET['user'])) {
    echo "User tidak ditemukan.";
    exit;
}

$user = mysqli_real_escape_string($conn, $_GET['user']);

$data = mysqli_query($conn, "
    SELECT 
        s.pertanyaan,
        s.opsi_a,
        s.opsi_b,
        s.opsi_c,
        s.opsi_d,
        j.jawaban_pilih,
        j.jawaban_benar,
        j.status
    FROM jawaban_siswa j
    JOIN soal s ON j.soal_id = s.id
    WHERE j.username = '$user'
    ORDER BY s.id ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Jawaban</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 14px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
        .card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 16px;
            background: #fafafa;
        }
        .benar {
            color: green;
            font-weight: bold;
        }
        .salah {
            color: red;
            font-weight: bold;
        }
        .kosong {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="hasil.php" class="back-btn">← Kembali</a>
        <h2>Detail Jawaban: <?= htmlspecialchars($user) ?></h2>

        <?php while($row = mysqli_fetch_assoc($data)) { ?>
            <div class="card">
                <p><b>Pertanyaan:</b> <?= htmlspecialchars($row['pertanyaan']) ?></p>
                <p>A. <?= htmlspecialchars($row['opsi_a']) ?></p>
                <p>B. <?= htmlspecialchars($row['opsi_b']) ?></p>
                <p>C. <?= htmlspecialchars($row['opsi_c']) ?></p>
                <p>D. <?= htmlspecialchars($row['opsi_d']) ?></p>

                <p><b>Jawaban siswa:</b> <?= $row['jawaban_pilih'] !== '' ? htmlspecialchars($row['jawaban_pilih']) : '-' ?></p>
                <p><b>Jawaban benar:</b> <?= htmlspecialchars($row['jawaban_benar']) ?></p>
                <p><b>Status:</b>
                    <?php if ($row['status'] == 'Benar') { ?>
                        <span class="benar">Benar</span>
                    <?php } elseif ($row['status'] == 'Salah') { ?>
                        <span class="salah">Salah</span>
                    <?php } else { ?>
                        <span class="kosong">Kosong</span>
                    <?php } ?>
                </p>
            </div>
        <?php } ?>
    </div>
</body>
</html>