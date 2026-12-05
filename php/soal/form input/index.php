<!DOCTYPE html>
<html>
<head>
    <title>Form Input Nama dan Email</title>
</head>
<body>
    <h2>Form Input Nama dan Email</h2>
    <form action="proses.php" method="POST">
        <h2>Nama:</h2><br>
        <input type="text" name="nama" required>
        <br><br>

        <h2>Email:</h2><br>
        <input type="email" name="email" required>
        <br><br>
        
        <button type="submit">Kirim</button>
    </form>
</body>
</html>