<?php
    $data = [
    ["nama"=>"Esya","nilai"=>75],
    ["nama"=>"Aura","nilai"=>80],
    ["nama"=>"Buya","nilai"=>85]

    ];

    echo"<table border = '1'>";
    echo"<tr><th>Nama</th><th>Nilai</th></tr>";

    foreach ($data as $d) {
        echo "<tr>";
        echo "<td>".$d ["nama"]."</td/>";
        echo "<td>".$d ["nilai"]."</td/>";
        echo "</tr>";
    }
?>