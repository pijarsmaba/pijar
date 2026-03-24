<?php
// Koneksi database
$conn = mysqli_connect("localhost","root","","db_sekolah");

// SIMPAN PENGATURAN SISTEM
if(isset($_POST['simpan_sistem'])){
$nama = $_POST['nama_sekolah'];
$alamat = $_POST['alamat'];
$email = $_POST['email'];
$telepon = $_POST['telepon'];
$tahun = $_POST['tahun_ajaran'];

mysqli_query($conn,"INSERT INTO pengaturan (nama_sekolah,alamat,email,telepon,tahun_ajaran)
VALUES('$nama','$alamat','$email','$telepon','$tahun')");
echo "<script>alert('Pengaturan sistem tersimpan');</script>";
}

// UBAH PASSWORD
if(isset($_POST['ubah_password'])){
$lama = $_POST['lama'];
$baru = $_POST['baru'];

mysqli_query($conn,"UPDATE admin SET password='$baru' WHERE password='$lama'");
echo "<script>alert('Password berhasil diubah');</script>";
}

// SIMPAN PROFIL
if(isset($_POST['simpan_profil'])){
$nama = $_POST['nama'];
$email = $_POST['email'];
$hp = $_POST['hp'];
$alamat = $_POST['alamat'];

mysqli_query($conn,"UPDATE admin SET 
nama='$nama',
email='$email',
hp='$hp',
alamat='$alamat'");
echo "<script>alert('Profil tersimpan');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Pengaturan Sekolah</title>

<style>
body{
font-family:Arial;
background:#f4f6f9;
margin:0;
padding:20px;
}

.container{
max-width:800px;
margin:auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
margin-top:40px;
}

.form-group{
margin-bottom:15px;
}

label{
display:block;
margin-bottom:5px;
font-weight:bold;
}

input, textarea{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:5px;
}

button{
background:#007bff;
color:white;
border:none;
padding:10px 15px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#0056b3;
}
</style>

</head>
<body>

<div class="container">

<h1>⚙️ Pengaturan Sekolah</h1>

<h2>Pengaturan Sistem</h2>
<form method="POST">
<div class="form-group">
<label>Nama Sekolah</label>
<input type="text" name="nama_sekolah">
</div>

<div class="form-group">
<label>Alamat</label>
<input type="text" name="alamat">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email">
</div>

<div class="form-group">
<label>Telepon</label>
<input type="text" name="telepon">
</div>

<div class="form-group">
<label>Tahun Ajaran</label>
<input type="text" name="tahun_ajaran">
</div>

<button name="simpan_sistem">Simpan Sistem</button>
</form>

<h2>Pengaturan Profil Admin</h2>
<form method="POST">
<div class="form-group">
<label>Nama</label>
<input type="text" name="nama">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email">
</div>

<div class="form-group">
<label>No HP</label>
<input type="text" name="hp">
</div>

<div class="form-group">
<label>Alamat</label>
<textarea name="alamat"></textarea>
</div>

<button name="simpan_profil">Simpan Profil</button>
</form>

<h2>Pengaturan Keamanan</h2>
<form method="POST">
<div class="form-group">
<label>Password Lama</label>
<input type="password" name="lama">
</div>

<div class="form-group">
<label>Password Baru</label>
<input type="password" name="baru">
</div>

<button name="ubah_password">Ubah Password</button>
</form>

</div>

</body>
</html>
