<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Anggota Perpustakaan</title>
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
            padding: 6px;
            text-align: left;
            font-size: 11px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .total-pinjam {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
        }
        .sedang-pinjam {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
        }
        .tidak-pinjam {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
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
        <h2>LAPORAN ANGGOTA PERPUSTAKAAN</h2>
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
                <th>ID Anggota</th>
                <th>Nama</th>
                <th>TTL</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Tgl Bergabung</th>
                <th>Total Pinjam</th>
                <th>Sedang Pinjam</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1;foreach($anggota as $isi){?>
            <tr>
                <td><?= $no;?></td>
                <td><?= $isi['anggota_id'];?></td>
                <td><?= $isi['nama'];?></td>
                <td><?= $isi['tempat_lahir'];?>, <?= $isi['tgl_lahir'];?></td>
                <td><?= $isi['jenkel'];?></td>
                <td><?= $isi['alamat'];?></td>
                <td><?= $isi['telepon'];?></td>
                <td><?= $isi['email'];?></td>
                <td><?= $isi['tgl_bergabung'];?></td>
                <td><span class="total-pinjam"><?= $isi['total_pinjam'];?></span></td>
                <td>
                    <?php if($isi['sedang_pinjam'] > 0){?>
                        <span class="sedang-pinjam"><?= $isi['sedang_pinjam'];?></span>
                    <?php }else{?>
                        <span class="tidak-pinjam">0</span>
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