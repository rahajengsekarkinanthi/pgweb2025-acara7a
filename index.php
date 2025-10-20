<html>

<body>
    <?php
    echo "Hallo semuanya!<br><br>";
    ?>

    <?php
    $kata = "Ini Tes";
    $angka = ("23");
    echo "$kata<br>";
    echo "$angka<br><br>";
    ?>

    <?php
    $teks = "Hallo semuanya!";
    echo "$teks<br><br>";
    ?>

    <?php
    $teks = "Hallo semuanya!";
    $teks2 = "12345";
    echo $teks . " " . "$teks2<br><br>";
    ?>

    <?php
    echo strlen("Hallo semuanya!<br><br>");
    ?>
    
    <?php
    echo strpos("Hallo semuanya!", "semua<br><br>");
    ?>

    <?php
    $nama[0] = "Joko";
    $nama[1] = "Parto";
    $nama[2] = "Jono";
    echo $nama[1] . " dan " . $nama[2] . " adalah tetangga Pak " . "$nama[0]<br><br>";
    ?>

    <?php
    $d = date("D");
    if ($d == "Sat")
        echo "Selamat berakhir pekan!";
    else
        echo "Semoga hari anda menyenangkan!<br><br>";
    ?>

    <?php
    $d = date("D");
    if ($d == "Sat") {
        echo "Hallo!<br />";
        echo "Selamat berakhir pekan! ";
        echo "Sampai jumpa di hari Senin!<br><br>";
    }
    ?>

    <?php
    $d = date("D");
    if ($d == "Sat")
        echo "Selamat berakhri pekan!";
    elseif ($d == "Sun")
        echo "Semoga hari Minggu anda menyenangkan!";
    else
        echo "Semoga hari anda menyenangkan!<br><br>";
    ?>


    <?php
    $x = 2;
    switch ($x) {
        case 1:
            echo "Angka 1";
            break;
        case 2:
            echo "Angka 2";
            break;
        case 3:
            echo "Angka 3";
            break;
        default:
            echo "Bukan angka antara 1 sampai 3<br><br>";
    }
    ?>

    <?php
    $i = 1;
    while ($i <= 5) {
        echo "Angka " . $i . "<br />";
        $i++;
    }
    ?>

    <?php
    $i = 0;
    do {
        $i++;
        echo "Angka " . $i . "<br />";
    }
    while ($i < 5);
    ?>

    <?php
    for ($i = 1; $i <= 5; $i++) {
        echo "Hello World!<br />";
    }
    ?>

    <?php
    $arr = array("satu", "dua", "tiga");
    foreach ($arr as $nilai) {
        echo "Nilai: " . $nilai . "<br />";
    }
    ?>

    <form action="welcome.php" method="post">
        Nama: <input type="text" name="nama" />
        Umur: <input type="text" name="umur" />
        <input type="submit" value="Kirim" />
    </form>

</body>

</html>