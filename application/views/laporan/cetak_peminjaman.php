<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .status-dipinjam {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .status-dikembalikan {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMINJAMAN BUKU</h2>
        <p>Perpustakaan SMPN 3 RAJA DESA</p>
        <?php if(!empty($tanggal_mulai) && !empty($tanggal_selesai)): ?>
            <p style="font-weight: bold; margin: 5px 0; color: #333;">Periode: <?= date('d/m/Y', strtotime($tanggal_mulai)); ?> s/d <?= date('d/m/Y', strtotime($tanggal_selesai)); ?></p>
        <?php else: ?>
            <p style="font-weight: bold; margin: 5px 0; color: #333;">Periode: Semua</p>
        <?php endif; ?>
        <p>Tanggal Cetak: <?= date('d/m/Y H:i:s'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pinjam</th>
                <th>ID Anggota</th>
                <th>Nama Anggota</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Jumlah Buku</th>
                <th>Tgl Dikembalikan</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1;foreach($peminjaman as $isi){?>
            <tr>
                <td><?= $no;?></td>
                <td><?= $isi['pinjam_id'];?></td>
                <td><?= $isi['anggota_id'];?></td>
                <td><?= $isi['nama_anggota'];?></td>
                <td><?= $isi['tgl_pinjam'];?></td>
                <td><?= $isi['tgl_balik'];?></td>
                <td>
                    <?php if($isi['status'] == 'Dipinjam'){?>
                        <span class="status-dipinjam">Dipinjam</span>
                    <?php }else{?>
                        <span class="status-dikembalikan">Dikembalikan</span>
                    <?php }?>
                </td>
                <td><?= $isi['jumlah_buku'];?> Buku</td>
                <td>
                    <?php if($isi['tgl_kembali'] != '0'){?>
                        <?= $isi['tgl_kembali'];?>
                    <?php }else{?>
                        -
                    <?php }?>
                </td>
            </tr>
        <?php $no++;}?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s'); ?></p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html> 