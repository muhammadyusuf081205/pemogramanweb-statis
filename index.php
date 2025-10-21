<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Website Sederhana</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <header>
        <h1>Biodata Mahasiswa</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="about.html">Tentang</a>
        </nav>
    </header>

    <main>
        <?php
        $host = "localhost";  
        $port = "5432";       
        $dbname = "biodata_mahasiswa"; 
        $user = "postgres";   
        $password = "12345678";   

        $conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

        if (!$conn) {
            die("<p style='color:red;'>Koneksi ke database gagal.</p>");
        }

        $result = pg_query($conn, "SELECT nama, nim, kelas, foto FROM tb_profil");

        if (!$result) {
            die("<p style='color:red;'>Query gagal: " . pg_last_error($conn) . "</p>");
        }

        while ($row = pg_fetch_assoc($result)) {
            echo "<section class='profil'>";
            echo "<img src='{$row['foto']}' alt='Foto Profil' class='foto-profil'>";
            echo "<p><strong>Nama:</strong> {$row['nama']}</p>";
            echo "<p><strong>NIM:</strong> {$row['nim']}</p>";
            echo "<p><strong>Kelas:</strong> {$row['kelas']}</p>";
            echo "</section>";
        }

        pg_close($conn);
        ?>

        <section>
            <button id="btnHello">Klik Saya</button>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Muhammad Yusuf.</p>
    </footer>

    <script>
        document.getElementById("btnHello").addEventListener("click", function() {
            alert("Terima kasih sudah berkunjung!");
        });
    </script>
</body>
</html>
