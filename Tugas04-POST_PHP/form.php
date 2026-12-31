<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penilaian Mahasantri</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #87CEEB, #E0F6FF);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px 0;
        }

        .container {
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 80, 150, 0.2);
        }

        h1 {
            text-align: center;
            color: #1685C5;
            font-size: 25px;
        }

        label {
            color: #286080;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #B5DDF0;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #39A9E8;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1685C5;
        }

        .output {
            background: #EAF8FF;
            padding: 15px;
            margin-top: 20px;
            border-radius: 10px;
            color: #286080;
        }

        .output h3 {
            color: #1685C5;
            margin-top: 0;
        }

        .lulus {
            color: green;
            font-weight: bold;
        }

        .tidak-lulus {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1><h1>📝 Form Penilaian Mahasantri</h1></h1>

        <form method="post">

            <label>Username :</label>
            <input type="text" name="username"
                   placeholder="Masukkan username" required>

            <br><br>

            <label>Password :</label>
            <input type="password" name="password"
                   placeholder="Masukkan password" required>

            <br><br>

            <label>Mata Kuliah :</label>
            <select name="matakuliah" required>
                <option value="">-- Pilih Jurusan --</option>
                <option value="Pengembangan Perangkat Lunak (PPL)">
                    Pengembangan Perangkat Lunak (PPL)
                </option>
                <option value="Digital Marketing (DM)">
                    Digital Marketing (DM)
                </option>
            </select>

            <br><br>

            <label>Nilai :</label>
            <input type="number" name="nilai" min="0" max="100"
                   placeholder="Masukkan nilai" required>

            <button type="submit">Proses</button>

        </form>

        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $username = htmlspecialchars($_POST['username']);
                $matakuliah = htmlspecialchars($_POST['matakuliah']);
                $nilai = (int) $_POST['nilai'];

                if ($nilai >= 75) {
                    $status = "LULUS";
                    $warna = "lulus";
                } else {
                    $status = "TIDAK LULUS";
                    $warna = "tidak-lulus";
                }

                echo "<div class='output'>";
                echo "<h3>Hasil Penilaian</h3>";

                echo "Username : " . $username . "<br><br>";
                echo "Password : ********<br><br>";
                echo "Jurusan : " . $matakuliah . "<br><br>";
                echo "Nilai : " . $nilai . "<br><br>";

                echo "Status : <span class='$warna'>$status</span>";

                echo "</div>";
            }
        ?>

    </div>

</body>
</html>
