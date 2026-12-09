<?php
$nama_depan="Erfian";
$nama_belakang="Junianto";

//echo $nama_depan."<br>".$nama_belakang;

$nilai1=30;
$nilai2=40;
$jumlah=$nilai1+$nilai2;
$selisih=$nilai1-$nilai2;
$kali=$nilai1*$nilai2;
$bagi=$nilai1/$nilai2;

echo "Jumlah dari " .$nilai1." + ".$nilai2." adalah : ".$jumlah."<br>";
echo "Selisih dari " .$nilai1." - ".$nilai2." adalah : ".$selisih."<br>";
echo "Hasil kali dari " .$nilai1." * ".$nilai2." adalah : ".$kali."<br>";
echo "Hasil bagi dari " .$nilai1." / ".$nilai2." adalah : ".$bagi."<br>";


/*/
if($nilai1 > $nilai2){
	echo "Nilai Lebih Besar";
}else 
if($nilai1 == $nilai2){
	echo "Nilai sama besar";
}else{
	echo "Nilai Lebih Kecil";
}


$buah = ["Apel","Mangga","Pisang","Kedongdong"];
// Indexed Array
foreach ($buah as $key => $item) {
	echo "Buah ke-".($key+1).": ".$item."<br>";
}
*/

?>