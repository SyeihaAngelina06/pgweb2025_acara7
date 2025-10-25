<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
        }
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Kumpulan Latihan PHP</h1>

        <div class="card">
            <div class="card-header">Variabel</div>
            <div class="card-body">
                <?php 
                //Variabel 
                $kata1 = "Hallo semuanya!";
                $kata2 = "Ini Tes";
                $angka1 = "12345";
                echo $kata1." ".$kata2." ".$angka1;
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">String</div>
            <div class="card-body">
                <?php
                 //String
                $teks = "Hallo semuanya!";
                echo $teks;
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Operator Penggabung String</div>
            <div class="card-body">
                <?php
                 // Operator Penggabung String 
                $teks = "Hallo semuanya!";
                $teks2= "12345";
                echo $teks . " " .$teks2;
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Mengetahui Panjang String</div>
            <div class="card-body">
                <?php
                //Mengetahui panjang string 
                echo strlen("Hallo semuanya!");
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Mencari Karakter di Dalam String</div>
            <div class="card-body">
                <?php
                // Mencari karakter di dalam string 
                echo strpos("Hallo semuanya!","semuanya");
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Array Numerik</div>
            <div class="card-body">
                <?php
                // Array numerik 
                $nama[0] = "Joko";
                $nama[1] = "Parto";
                $nama[2] = "Jono";
                echo $nama[1]." dan ".$nama[2]." adalah tetangga Pak ".$nama[0];
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Array Multidimensi</div>
            <div class="card-body">
                <?php
                 // Array multidimensi
                $keluarga = array
                (
                "Joko"=>array
                (
                "Jojon",
                "Joni",
                "Joana"
                ),
                "Parto"=>array
                (
                "Parmi"
                ),
                "Warto"=>array
                (
                "Warman",
                "Warno",
                "Warmin"
                )
                );
                echo $keluarga["Joko"][2] ." adalah anggota keluarga Joko";
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">If..Else</div>
            <div class="card-body">
                <?php
                // Menggunakan if..else
                $d=date("D");
                if ($d=="Sat")
                echo "Selamat berakhir pekan!";
                else
                echo "Semoga hari anda menyenangkan!";
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">If..Elseif..Else</div>
            <div class="card-body">
                <?php
                $d=date("D");
                if ($d=="Mon")
                {
                echo "Hallo!<br />";
                echo "Selamat berakhir pekan! ";
                echo "Sampai jumpa di hari Senin!";
                }
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Elseif</div>
            <div class="card-body">
                <?php
                $d=date("Sun");
                if ($d=="Sat")
                echo "Selamat berakhir pekan!";
                elseif ($d=="Sun")
                echo "Semoga hari Minggu anda menyenangkan!";
                else
                echo "Semoga hari anda menyenangkan!";
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Switch</div>
            <div class="card-body">
                <?php
                // Menggunakan switch 
                $x = 2;
                switch ($x)
                {
                case 1: echo "Angka 1";
                break;
                case 2: echo "Angka 2";
                break;
                case 3: echo "Angka 3";
                break;
                default:echo "Bukan angka antara 1 sampai 3";
                }
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Perulangan While</div>
            <div class="card-body">
                <?php
                $i=1;
                while($i<=5)
                { echo "Angka " . $i . "<br />";
                $i++;
                }
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Perulangan Do...While</div>
            <div class="card-body">
                <?php
                $i=0;
                do
                {
                $i++;
                echo "Angka " . $i . "<br />";
                }
                while ($i<4);
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Perulangan For</div>
            <div class="card-body">
                <?php
                for ($i=1; $i<=5; $i++)
                {
                echo "Hallo Angel!<br />";
                }
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Perulangan For Each</div>
            <div class="card-body">
                <?php
                //Menggunakan For Each 
                $arr=array("Angel", "Nawra", "Tiara","Mira","Cipa");
                foreach ($arr as $nilai)
                {
                echo "Nilai: " . $nilai . "<br />";
                }
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Function</div>
            <div class="card-body">
                <?php
                function tulisNama()
                {
                echo "Krakatau";
                }
                tulisNama();
                ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Form</div>
            <div class="card-body">
                <form action="welcome.php" method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama:</label>
                        <input type="text" class="form-control" id="nama" name="nama" />
                    </div>
                    <div class="mb-3">
                        <label for="umur" class="form-label">Umur:</label>
                        <input type="text" class="form-control" id="umur" name="umur" />
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>