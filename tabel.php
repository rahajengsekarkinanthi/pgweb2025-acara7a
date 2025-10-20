<html>

<body>
    <?php
    $kecamatan = [
        ["id" => 1, "kecamatan" => "Moyudan"],
        ["id" => 2, "kecamatan" => "Minggir"],
        ["id" => 3, "kecamatan" => "Seyegan"],
        ["id" => 4, "kecamatan" => "Godean"],
        ["id" => 5, "kecamatan" => "Gamping"],
        ["id" => 6, "kecamatan" => "Mlati"],
        ["id" => 7, "kecamatan" => "Depok"],
        ["id" => 8, "kecamatan" => "Berbah"],
        ["id" => 9, "kecamatan" => "Prambanan"],
        ["id" => 10, "kecamatan" => "Kalasan"],
        ["id" => 11, "kecamatan" => "Ngemplak"],
        ["id" => 12, "kecamatan" => "Ngaglik"],
        ["id" => 13, "kecamatan" => "Sleman"],
        ["id" => 14, "kecamatan" => "Tempel"],
        ["id" => 15, "kecamatan" => "Turi"],
        ["id" => 16, "kecamatan" => "Pakem"],
        ["id" => 17, "kecamatan" => "Cangkringan"]
    ];
    ?>

    <?php
    echo "<table border='1' cellpadding='5'><tr><th>No</th><th>Kecamatan</th></tr>";

    foreach ($kecamatan as $data) {
        echo "<tr>
        <td>{$data['id']}</td>
        <td>{$data['kecamatan']}</td>
    </tr>";
    }

    echo "</table>";
    ?>

</body>

</html>