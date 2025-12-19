<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../../aset/tampilan/warna.js" defer></script>    
    <script src="../../aset/tampilan/kalender.js" defer></script>    
    <link rel="stylesheet" href="../../aset/tampilan/kalender.css">
    <title>Planner</title>
</head>
<?php
include '../../aset/database/koneksi.php';

// PROCESS SAVE FIRST
if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['title']);
    $isi   = mysqli_real_escape_string($conn, $_POST['journal']);
    $hari  = mysqli_real_escape_string($conn, $_POST['day_']);
    $jam   = mysqli_real_escape_string($conn, $_POST['clock']);
    $tanggal = date("Y-m-d");

    if (!empty($_POST['list'])) {
        $id = mysqli_real_escape_string($conn, $_POST['list']);
        $query = "UPDATE content SET title='$judul', journal='$isi', day_='$hari', clock='$jam' WHERE list='$id'";
    } else {
        $check = "SELECT list FROM content WHERE day_='$hari' AND clock='$jam'";
        $result_check = mysqli_query($conn, $check);
        if (mysqli_num_rows($result_check) > 0) {
            $query = "UPDATE content SET title='$judul', journal='$isi' WHERE day_='$hari' AND clock='$jam'";
        } else {
            $query = "INSERT INTO content (title, day_, clock, journal, created_at) VALUES ('$judul', '$hari', '$jam', '$isi', '$tanggal')";
        }
    }

    mysqli_query($conn, $query);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
// Handle DELETE
if (isset($_POST['hapus'])) {
    if (!empty($_POST['list'])) {
        $id = mysqli_real_escape_string($conn, $_POST['list']);
        $query = "DELETE FROM content WHERE list = '$id'";
        mysqli_query($conn, $query);
    }
    // Redirect to refresh the page after delete
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// ONLY AFTER SAVE (OR ON NORMAL LOAD): FETCH DATA
$sql = "SELECT list, title, journal, day_, clock FROM content ORDER BY clock, FIELD(day_, 'senin','selasa','rabu','kamis','jumat','sabtu','minggu')";
$result = mysqli_query($conn, $sql);

$entries = [];
while ($row = mysqli_fetch_assoc($result)) {
    $entries[$row['day_']][$row['clock']] = [
        'list'    => $row['list'],
        'title'   => $row['title'],
        'journal' => $row['journal']
    ];
}
?>
<body>

<header>
    <a href="#"><</a>
    <h1>Desember 2025 (15-21)</h1>
    <a href="desember2025(2).php">></a>
</header>

<!--(view) tabel-->
<section class="time">
    <table border="1px" cellpadding="15px">
        <thead>
            <tr>
                <th></th>
                <th>senin</th>
                <th>selasa</th>
                <th>rabu</th>
                <th>kamis</th>
                <th>jumat</th>
                <th>sabtu</th>
                <th>minggu</th>
            </tr>
        </thead>

<!--upper table-->
        <tbody>
            <?php
            $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
            $times = [];
            for ($h = 0; $h < 24; $h++) {
                $times[] = sprintf('%02d:00', $h);
            }

            foreach ($times as $time): ?>
                <tr>
                    <td><?= $time ?></td>
                    <?php foreach ($days as $day):
                        $e = $entries[$day][$time] ?? null;
                    ?>
                        <td class="kotak"
                            data-time="<?= $time ?>"
                            data-day="<?= $day ?>"
                            <?= $e ? ' data-entry-id="' . htmlspecialchars($e['list']) . '"' : '' ?>
                            <?= $e ? ' data-title="' . htmlspecialchars($e['title']) . '"' : '' ?>
                            <?= $e ? ' data-journal="' . htmlspecialchars($e['journal']) . '"' : '' ?>
                        >
                            <?= $e ? htmlspecialchars($e['title']) : '' ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>  
</section>

<!--input card-->
<div class="jurnal">
    <div class="jurnal-content">
        <div class="jurnal-header">
            <h2 id="jurnalTitle">Tambah Jurnal</h2>
        </div>
        <div class="info-text" id="timeInfo"></div>
        
<!--element-->
        <form id="eventForm" method="POST">
            <input type="hidden" id="eventId" name="list">
            <input type="hidden" id="eventDay" name="day_">
            <input type="hidden" id="eventTime" name="clock">
            
            <div class="form-group">
                <label for="eventTitle">Judul Jurnal</label>
                <input type="text" id="eventTitle" name="title" required>
            </div>
            <div class="form-group">
                <label for="eventDescription">Isi Jurnal</label>
                <textarea id="eventDescription" name="journal" required></textarea>
            </div>
            
            <div class="button-group">
                <button type="button" class="btn btn-secondary close">Batal</button>
                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <button type="submit" name="hapus" id="deleteBtn" class="btn btn-danger" style="display:none;">Hapus</button>
            </div>
        </form>
    </div>
</div>

