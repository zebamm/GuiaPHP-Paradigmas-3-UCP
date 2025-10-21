<?php
$i=2;

echo "Tabla del 2 hasta el 20 (con for)<br>";
for($i=2; $i<=20; $i=$i+2){
    echo "$i <br>";
}

echo "<br>Hasta el 40 (con while)<br>";
while($i<=40){
    echo "$i <br>";
    $i=$i+2;
}

echo "<br>Hasta el 60 (con do/while)<br>";
do{
    echo "$i <br>";
    $i=$i+2;
}while($i<=60);
?>