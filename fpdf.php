<?php

class FPDF {

    function AddPage() {}
    function SetFont($fam,$style='',$size=12) {}
    function Cell($w,$h,$txt) {
        echo $txt . " ";
    }
    function Ln() {
        echo "<br>";
    }
    function Output() {}
}

?>