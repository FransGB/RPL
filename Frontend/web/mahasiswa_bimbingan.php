<?php
$query_mahasiswa = "SELECT nama_mahasiswa, nim FROM mahasiswa WHERE id_dosen_pembimbing = $id_dosen";
$result_mahasiswa = mysqli_query($koneksi, $query_mahasiswa);
?>
<div class="charts">
    <div class="charts-card">
        <p class="chart-title">Daftar Mahasiswa</p>
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                </tr>
            </thead>
            <tbody>
                <?php while($mhs = mysqli_fetch_assoc($result_mahasiswa)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($mhs['nim']); ?></td>
                    <td><?php echo htmlspecialchars($mhs['nama_mahasiswa']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>