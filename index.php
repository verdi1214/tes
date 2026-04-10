<?php
// ================= DATA KARYAWAN =================
$karyawan = [
    ["Renata",3,"K",1],
    ["Tuti",1,"BK",0],
    ["Cantika",2,"K",1],
    ["Siti",1,"K",3],
    ["Rena",3,"BK",0],
    ["Nia",1,"K",3],
    ["Rika",2,"K",2],
    ["Naila",2,"BK",0],
    ["Putri",1,"K",1],
    ["Dina",3,"BK",0],
];

// ================= FUNGSI GAJI POKOK =================
function gajiPokok($gol){
    switch($gol){
        case 1: return 2900000;
        case 2: return 3400000;
        case 3: return 4500000;
        default: return 0;
    }
}

// ================= FUNGSI FORMAT RUPIAH =================
function rupiah($angka){
    return "Rp " . number_format($angka,0,',','.');
}

$totalGaji = 0;
$tertinggi = 0;
$terendah = PHP_INT_MAX;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Gaji PT. Segar</title>
    <style>
        body{
            font-family: Arial;
            background: linear-gradient(to right,#4e73df,#1cc88a);
            padding:20px;
            color:white;
        }
        h2{
            text-align:center;
        }
        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            color:black;
            border-radius:10px;
            overflow:hidden;
        }
        th, td{
            padding:10px;
            text-align:center;
        }
        th{
            background:#4e73df;
            color:white;
        }
        tr:nth-child(even){
            background:#f2f2f2;
        }
        .summary{
            margin-top:20px;
            background:white;
            color:black;
            padding:15px;
            border-radius:10px;
            width:50%;
        }
        button{
            padding:10px 15px;
            background:#e74a3b;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            margin-top:15px;
        }
        button:hover{
            background:#c0392b;
        }
        @media print {
            button{
                display:none;
            }
            body{
                background:white;
                color:black;
            }
        }
    </style>
</head>
<body>

<h2>
DAFTAR GAJI PT. SEGAR <br>
Verdiansyah - X Rekayasa Perangkat Lunak
</h2>

<table border="1">
<tr>
<th>No</th>
<th>Nama</th>
<th>Gol</th>
<th>Status</th>
<th>Anak</th>
<th>Gaji Pokok</th>
<th>Tunj. Istri</th>
<th>Tunj. Anak</th>
<th>Gaji Kotor</th>
<th>PPH 15%</th>
<th>Gaji Bersih</th>
</tr>

<?php
$no=1;
foreach($karyawan as $data){

    $nama   = $data[0];
    $gol    = $data[1];
    $status = $data[2];
    $anak   = $data[3];

    $gapok = gajiPokok($gol);

    // Tunjangan Istri
    $tIstri = ($status=="K") ? 0.15*$gapok : 0;

    // Tunjangan Anak
    if($status=="K"){
        if($anak==1) $tAnak=0.10*$gapok;
        elseif($anak==2) $tAnak=0.15*$gapok;
        elseif($anak==3) $tAnak=0.20*$gapok;
        else $tAnak=0;
    } else {
        $tAnak=0;
    }

    $gajiKotor = $gapok+$tIstri+$tAnak;
    $pph = 0.15*$gajiKotor;
    $gajiBersih = $gajiKotor-$pph;

    $totalGaji += $gajiBersih;

    if($gajiBersih > $tertinggi) $tertinggi=$gajiBersih;
    if($gajiBersih < $terendah) $terendah=$gajiBersih;

    echo "<tr>
    <td>$no</td>
    <td>$nama</td>
    <td>$gol</td>
    <td>$status</td>
    <td>$anak</td>
    <td>".rupiah($gapok)."</td>
    <td>".rupiah($tIstri)."</td>
    <td>".rupiah($tAnak)."</td>
    <td>".rupiah($gajiKotor)."</td>
    <td>".rupiah($pph)."</td>
    <td><b>".rupiah($gajiBersih)."</b></td>
    </tr>";

    $no++;
}
?>

</table>

<div class="summary">
<h3>Total Gaji Bersih: <?php echo rupiah($totalGaji); ?></h3>
<h3>Gaji Tertinggi : <?php echo rupiah($tertinggi); ?></h3>
<h3>Gaji Terendah : <?php echo rupiah($terendah); ?></h3>

<button onclick="cetak()">Cetak Laporan</button>
</div>

<script>
function cetak(){
    window.print();
}
</script>
</body>
</html>

