<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Biodata</title>
    <style>
        body{
            font-family: Arial;
            background: #f3e8ff;
            display: flek;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container{
            width: 42opx;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            color: #7e57c2;
            margin-bottom: 25px;
        }

        label{
            font-weight: bold;
            color: #6a1b9a;
        }

        input[type=text],
        textarea,
        select{
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 18px;
            border: 2px solid #d1c4e9;
            border-radius: 10px;
            outline: none;
        }

        textarea{
            resize: none;
            height: 70px;
        }

        .hobi{
            margin-top: 10px;
            margin-bottom: 18px;
        }

        input[type=file]{
            margin-top: 10px;
            margin-bottom: 20px;
        }

        button{
            width: 100%;
            padding: 12px;
            background: #9575cd;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover{
            background: #7e57c2;
        }

        .hasil{
            margin-top: 25px;
            background: #f3e5f5;
            padding: 15px;
            border-radius: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Biodata Mahasiswa</h2>
        <form method="post" enctype="multipart/form-data" >
            <label>Nama</label>
            <input type="text" name="nama">

            <label>Alamat</label>
            <textarea name="alamat"></textarea>

            <label>Jurusan</label>
            <select name="jurusan">
                <option>Sistem Informasi</option>
                <option>Teknik Industri</option>
                <option>Pendidikan Teknologi Informasi</option>
            </select>

            <label>hobi</label>
            <div class="hobi">
                <input type="checkbox" name="hobi[]" value="Melukis">Melukis
                <input type="checkbox" name="hobi[]" value="Menyanyi">Menyanyi
                <input type="checkbox" name="hobi[]" value="Tidur">Tidur
            </div>

            <label>Upload Foto</label>
            <input type="file" name="foto">

            <button type="submit" name="submit">
                Tampilkan Biodata
            </button>
        </form>
        <?php
        if(isset($_POST['sub'])){
            $nama = $_POST['nama'];
            $alamat = $_POST['alamat'];
            $jurusan = $_POST['jurusan'];

            echo "<div class ='hasil'>";
            echo "<h3> Hasil Biodata </h3>";

            echo "Nama : ".$nama. "<br><br>";
            echo "Alamat : ".$alamat. "<br><br>";
            echo "Jurusan : ".$jurusan. "<br><br>";

            if(isset($_POST['hobi'])){
                echo "Hobi : ";
                foreach($_POST['hobi'] as $hobi){
                    echo $hobi.", ";
                }
            }
            echo "</div>";
        }
    </div>

</body>
</html>