<?php
$nilai = [
    ["nama" => "Jaka", "tugas" => 80, "uts" => 75, "uas" => 85],
    ["nama" => "Sinta", "tugas" => 90, "uts" => 88, "uas" => 92],
    ["nama" => "Budi", "tugas" => 70, "uts" => 65, "uas" => 78],   
];

echo "<b>Output :</b><br><br>";
foreach ($nilai as $nilai) {
    echo "Nama: " . $nilai['nama'] . "<br>";
    echo "Nilai Tugas: " . $nilai['tugas'] . "<br>";
    echo "Nilai UTS: " . $nilai['uts'] . "<br>";
    echo "Nilai UAS: " . $nilai['uas'] . "<br>";
    echo "----------------------------<br><br>";
}
?>