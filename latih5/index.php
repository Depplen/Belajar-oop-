<?php
include "Mahasiswa.php";
$mahasiswaTI1 = new Mahasiswa();
$mahasiswaTI1->setData('A11.2000.00001', 'Fulan', 'Teknik
Informatika');
$mahasiswaTI2 = new Mahasiswa();
$mahasiswaTI2->setData('A11.2000.00001', 'junior', 'sistem informasi');

echo "Data Mahasiswa TI: <br>";

echo "NIM: " . $mahasiswaTI1->nim . "<br>";
echo "Nama: " . $mahasiswaTI1->nama . "<br>";
echo "Program Studi: " . $mahasiswaTI1->programStudi . "<br>";
"<br>";

echo "Data Mahasiswa TI (getData): <br>";
echo "NIM: " . $mahasiswaTI2->getData()['nim'] . "<br>";
echo "Nama: " . $mahasiswaTI2->getData()['nama'] . "<br>";
echo "Program Studi: " . $mahasiswaTI2->getData()['programStudi'] . "<br>";

