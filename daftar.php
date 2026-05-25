<?php
include('koneksi.php');

if(isset($_POST['admin'])) {
    $username = $_POST['$username'];
    $email = $_POST['$email'];
    $password = $_POST['$password'];

    $sql = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$password')";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        echo "Data berhasil disimpan.";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman register</title>
</head>
<body>

    <h2>form register</h2>

    <form action="daftar.php" method="POST">
        <label>username:</label><br>
        <input type="text" name="username" required><br></br>

        <label>email:</label><br>
        <input type="email" name="email" required><br></br>

        <label>password:</label><br>
        <input type="password" name="password" required><br></br>

        <button type="submit" name="daftar">Daftar sekarang</button>

</form>

</body>
</html>