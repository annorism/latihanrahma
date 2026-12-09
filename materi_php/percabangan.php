<?php
$nilai1=40;

/**
if($nilai1 <> 0){
    echo "Variabel ini lebih atau kurang dari 0";
}else{
    echo "Variabel ini sama dengan 0";
}
**/


if($nilai1 >= 0 && $nilai1 <= 40){ 
    echo "Nilai berada diantara 0 sampai 40";           
}else{
    echo "Nilai tidak berada diantara 0 sampai 40";
}


/**
switch($nilai1){
    case 10:
        echo "Nilai 10";
        break;
    case 20:
        echo "Nilai 20";
        break;
    case 30:
        echo "Nilai 30";
        break;  
        case 40:
        echo "Nilai 40";
    default:
        echo "Nilainya bukan 10, 20, 30, atau 40";
}
 **/
?>