<?php

$file = $_GET['name'];

$openfile = fopen($file, "a+");

$readfile = file_get_contents($file);

while (!feof($openfile)) {

    echo fgets($openfile);

    echo "<br>";
}
?>
