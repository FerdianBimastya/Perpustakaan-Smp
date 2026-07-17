<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Perpustakaan</title>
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
        .stok {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
        }
        .dipinjam {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
        }
        .tersedia {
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
        <h2>LAPORAN BUKU PERPUSTAKAAN</h2>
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
                <th>ID Buku</th>
                <th>ISBN</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Rak</th>
                <th>Stok</th>
                <th>Dipinjam</th>
                <th>Tersedia</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1;foreach($buku as $isi){?>
            <tr>
                <td><?= $no;?></td>
                <td><?= $isi['buku_id'];?></td>
                <td><?= $isi['isbn'];?></td>
                <td><?= $isi['title'];?></td>
                <td><?= $isi['pengarang'];?></td>
                <td><?= $isi['penerbit'];?></td>
                <td><?= $isi['thn_buku'];?></td>
                <td><?= $isi['nama_kategori'];?></td>
                <td><?= $isi['nama_rak'];?></td>
                <td><span class="stok"><?= $isi['jml'];?></span></td>
                <td><span class="dipinjam"><?= $isi['sedang_dipinjam'];?></span></td>
                <td>
                    <?php $tersedia = $isi['jml'] - $isi['sedang_dipinjam'];?>
                    <span class="tersedia"><?= $tersedia;?></span>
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