<?php include 'koneksi.php'; ?>

<?php
// 🔥 Tambahkan ini (WAJIB biar grafik jalan)
$hadir = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Hadir'"));
$izin = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Izin'"));
$sakit = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Sakit'"));
$alpa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi WHERE status='Alpa'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Guru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📊 Laporan Absensi Guru</h2>

    <a href="index.php" class="btn">⬅ Kembali</a>

    <!-- 🔥 WRAPPER GRAFIK -->
    <div class="chart-box">
        <canvas id="myChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            datasets: [{
                label: 'Jumlah Absensi',
                data: [<?= $hadir ?>, <?= $izin ?>, <?= $sakit ?>, <?= $alpa ?>]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
    </script>

    <!-- TABEL -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama Guru</th>
            <th>Tanggal</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM absensi 
            JOIN guru ON absensi.id_guru = guru.id_guru");

        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_guru']; ?></td>
            <td><?= $d['tanggal']; ?></td>
            <td>
                <?php
                if ($d['status'] == "Hadir") {
                    echo "<span class='status-hadir'>Hadir</span>";
                } elseif ($d['status'] == "Izin") {
                    echo "<span class='status-izin'>Izin</span>";
                } elseif ($d['status'] == "Sakit") {
                    echo "<span class='status-sakit'>Sakit</span>";
                } else {
                    echo "<span class='status-alpa'>Alpa</span>";
                }
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>