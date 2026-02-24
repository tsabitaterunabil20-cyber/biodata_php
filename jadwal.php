<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kelas</title>
    <style>
 body{
    margin:0;
    font-family: 'Poppins', sans-serif;
    color: #ff69b4;
    background: linear-gradient(135deg,#ff9ecf,#ffc1e3);
}

h3{
    color: #ff1493;
  }

.card{
    width:80%;
    margin:30px auto;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#ff1493;
}

.section{
    margin-top:25px;
    padding:15px;
    background:#ffe6f2;
    border-radius:15px;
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

 th.hari-piket {
    color: #ff4aa5ff;
    background-color: #ffa6d7ff;
 }

th{
    background:#FFB2D9;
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

td.highlight {
     background-color: #fff;
     color: #ff1493; 
     font-weight: bold;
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
        <h2>Jadwal Pelajaran</h2>
        <table>
            <tr>
                <th>Hari / Jam</th>
                <?php for ($jam = 1; $jam <= 10; $jam++) { echo "<th>Jam $jam</th>"; } ?>
            </tr>
            <?php
            $jadwal = [
                "Senin" => ["MTK","MTK","SJR","PABP","PABP","PABP","BNG","BNG","BIN","BIN"],
                "Selasa" => ["IPAS","IPAS","IPAS","IPAS","PPS","PPS","BJW","BJW","SNM","SNM"],
                "Rabu" => ["PGD","PGD","PGD","PGD","PGD","PGD","PGD","PGD","PGD","PGD"],
                "Kamis" => ["POR","POR","POR","SJR","BNG","BNG","MTK","MTK","BIN","BIN"],
                "Jumat" => ["INFOR","INFOR","KKA","KKA","IPAS","IPAS","PGD","PGD","",""]
            ];

            foreach ($jadwal as $hari => $mapel) {
                echo "<tr>";
                echo "<th>$hari</th>";
                foreach ($mapel as $m) {
                    echo "<td>$m</td>";
                }
                echo "</tr>";
            }
            ?>
        </table>
    </div>
       
     <div class="card">
        <h2>Jadwal Piket Kelas</h2>
        <table>
            
            <?php
            $piket = [
                "Senin" => ["Cindy","Nata","Rasya","Tsabita","Yusuf","Naila","Habibi","Kartika"],
                "Selasa" => ["Keisha","Nail","Shafanira","Wahyu","Aurora","Sila","Syauqi",""],
                "Rabu" => ["Anin","Shifa","Dzaky","Tania","Vino","Fasya","Eka",""],
                "Kamis" => ["Aida","Ibnu","Maharani","Tegar","Alyaa","Denia","Ravid",""],
                "Jumat" => ["Aqila","Raka","Alais","Rayhan","Gendhis","Cloudya","Azis",""]
            ];

            foreach ($piket as $hari => $siswa_hari) {
                echo "<tr><th colspan='8' class='hari-piket'>$hari</th></tr>";
                echo "<tr>";
                foreach ($siswa_hari as $nama) {
                    if ($nama == "Tsabita") { 
                        echo "<td class='highlight'>$nama</td>";
                    } else {
                        echo "<td>$nama</td>";
                    }
                }
                echo "</tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>