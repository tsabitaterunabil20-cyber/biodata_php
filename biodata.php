<?php
date_default_timezone_set("Asia/Jakarta");

$nama_lengkap = "Tsabita Teru Nabil Ghaziyah";
$nama_panggilan = "Teru";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tgl = 22;
$bulan = 9;
$tahun = 2010;
$alamat = "Jl. Kauman Barat III No. 32, Palebon, Kec. Pedurungan, Kota Semarang, Jawa Tengah";
$keinginan = "Menjadi wanita sukses.";
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$no_wa = " 085725751776";
$email = "tsabitaterunabil20@email.com";
$motto = "Hope for the best, prepare for the worst.";
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun;
$tahun_10 = $tahun_sekarang + 10;
$umur_10 = $umur + 10;
$foto = "foto.jpeg"
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Tsabita Teru</title>

    <link rel="stylesheet" 
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
html,
body{
    margin:0;
    font-family: 'Poppins', sans-serif;
    color: #ff69b4;
    background: linear-gradient(135deg,#ff9ecf,#ffc1e3);
}

  strong, b {
    color: #ff3399; 
    font-weight: bold;
}

h3 {
    color: #ff3399; /* pink */
  }

.card{
    width:80%;
    margin:30px auto;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h1{
    text-align:center;
    color:#ff1493;
}

.section{
    margin-top:25px;
    padding:15px;
    background:#ffe6f2;
    border-radius:15px;
}

img{
    width:150px;
    height:150px;
    border-radius:50%;
    display:block;
    margin:10px auto;
    border:5px solid #ff69b4;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ff69b4;
    padding:8px;
    text-align:center;
}

th{
    background:#ffb6d9;
}

a{
    display:inline-block;
    padding:10px 15px;
    background:#ff1493;
    color:white;
    border-radius:10px;
    text-decoration:none;
    margin-top:20px;
}

a:hover{
    background:#ff69b4;
}

marquee{
    background:#ff1493;
    color:white;
    padding:10px;
    font-weight:bold;
}

body{
    cursor: none;
}

.cursor-heart{
    position: fixed;
    font-size: 20px;
    pointer-events: none;
    z-index: 9999;
}

.card{
    animation: fadeIn 1.5s ease-in-out;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform: translateY(30px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}

.btn-center{
    text-align: center;
    margin-top: 20px;
}

.profile-container{
    text-align:center;
    margin-bottom:20px;
}

.profile-container img{
    width:170px;
    height:170px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #ff69b4;
    box-shadow:0 0 20px #ffb6d9;
    transition:0.3s;
}

.profile-container img:hover{
    transform:scale(1.05);
}
</style>

</head>
<body>

<script>
const heartCursor = document.createElement("div");
heartCursor.classList.add("cursor-heart");
heartCursor.innerHTML = "🩷";
document.body.appendChild(heartCursor);

document.addEventListener("mousemove", function(e){
    heartCursor.style.left = e.clientX + "px";
    heartCursor.style.top = e.clientY + "px";
});
</script>

   <div class="card">

<h1><i class="fa-solid fa-heart"></i> MY BIODATA</h1>

<div class="profile-container">
    <img src="<?php echo $foto; ?>" class="profile-img" alt="Foto Profil">
</div>


<div class="section">
<p><b>Nama Lengkap:</b> Tsabita Teru Nabil Ghaziyah</p>
<p><b>Nama Panggilan:</b> Teru</p>
<p><b>Umur:</b> 16 tahun</p>
<p><b>TTL:</b> Semarang, 22-9-2010</p>
<p><b>Agama:</b> Islam</p>
<p><b>Alamat:</b> Jl. Kauman Barat III No. 32, Palebon, Kec. Pedurungan, Kota Semarang, Jawa Tengah</p>
<p><b>Gender:</b> Perempuan</p>
<p><b>Kewarganegaraan:</b> Indonesia</p>
<p><b>No WA:</b> 085725751776</p>
<p><b>Email:</b> tsabitaterunabil20@gmail.com</p>
</div>

<div class="section">
<h3>Hobi</h3>
<ol>
<li>Mendengarkan musik</li>
<li>Membaca novel</li>
<li>Menggambar</li>
</ol>

<h3> Makanan Favorit</h3>
<ul type="square">
<li>Nasi Goreng</li>
<li>Sate Ayam</li>
<li>Martabak</li>
<li>Kue Bandung</li>
</ul>

<h3> Minuman Favorit</h3>
<ol type="A">
<li>Matcha</li>
<li>Jus Mangga</li>
<li>Susu</li>
</ol>
</div>

<div class="section">
<h3> Skills</h3>
HTML <input type="range" value="100"><br>
Design <input type="range" value="75"><br>
Public Speaking <input type="range" value="80">
</div>

<div class="section">
<h3> Riwayat Pendidikan</h3>
<table>
<tr>
<th>Tingkat</th>
<th>Sekolah</th>
<th>Mulai</th>
<th>Lulus</th>
</tr>
<tr>
<td>SD</td>
<td>SDN 01 Palebon</td>
<td>2016</td>
<td>2022</td>
</tr>
<tr>
<td>SMP</td>
<td>MTsN 02 Semarang</td>
<td>2022</td>
<td>2025</td>
</tr>
<tr>
<td>SMA</td>
<td>SMKN 08 Semarang</td>
<td>2025</td>
<td>-</td>
</tr>
</table>
</div>

<div class="section">
<h3> 10 Tahun Lagi</h3>
<p>
Hai namaku <?php echo $nama_panggilan; ?>, saat ini tahun <?php echo $tahun_sekarang; ?>, aku adalah siswi kelas 10 yang berumur <?php echo $umur; ?> tahun. 10 tahun lagi di tahun <?php echo $tahun_10; ?>, di umur <?php echo $umur_10; ?> tahun aku adalah seorang perempuan yang berkarier di bidang engineering. Aku ingin menempuh kuliah di jurusan teknik, meningkatkan skill, dan membangun karier yang sukses serta membanggakan.
</p>
</div>

<marquee>Hope for the best, prepare for the worst.</marquee>

<div class="btn-center">
    <a href="jadwal.php">Lihat Jadwal</a>
</div>

</body>

</html>