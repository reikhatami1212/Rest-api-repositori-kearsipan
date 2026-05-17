<?php

$data =file_get_contents ('tes.json');
$data =json_decode($data,true) ;
$menu = $data['menu'];
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Belajar Rest API - TAMIKA RESTAURANT</title>

<style>

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", sans-serif;
}

body {
  background: #fafafa;
}

header {
  background: #111111;
  color: white;
  padding: 20px;
  text-align: center;
}
header p {}
nav {
  background: #fff;
  display: flex;
  justify-content: center;
  gap: 30px;
  padding: 15px;
  border-bottom: 1px solid #ddd;
  position: sticky;
  top: 0;
}

nav a {
  text-decoration: none;
  color: #333;
  font-weight: bold;
}

nav a:hover {
  color: crimson;
}

.section {
  padding: 60px 10%;
}

.section h2 {
  margin-bottom: 30px;
  color: #222;
}

.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  transition: 0.2s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card h3 {
  margin-bottom: 10px;
}

.price {
  color: crimson;
  font-weight: bold;
}

.hargalama{
  color: #ff2f2f; 
  text-decoration: line-through;
}

.hargabaru {
  color: #000000;
  font-weight : bold;

}
.gambar {
  width:170px ;
  height: 170px ;
}

footer {
  background: #111;
  color: white;
  text-align: center;
  padding: 20px;
  margin-top: 60px;
}

button{
display:block;
margin:40px auto;
padding:12px 28px;

background:white;
color:black;

border:2px solid black;
border-radius:12px;

font-size:16px;
font-weight:600;
letter-spacing:1px;

cursor:pointer;
transition:all 0.25s ease;
}

button:hover{
background:black;
color:white;
transform:translateY(-2px);
box-shadow:0 6px 18px rgba(0,0,0,0.15);
}

button:active{
transform:translateY(1px);
box-shadow:none;
}

</style>

</head>
<body>

<header>
  <h1>TAMIKA JAPANESE RESTAURANT</h1>
  <p>Makanan Jepang Ga harus Mahal</p>
</header>

<nav>
  <a href="#all-menu">All Menu</a>
  <a href="#appetizer">Appetizer</a>
  <a href="#main-course">Main Course</a>
  <a href="#drinks">Drinks</a>
</nav>

<!-- SEMUA MENU -->

<section id="all-menu" class="section">
  <h2>All Menu</h2>

  <div class="menu-grid">
  <?php foreach($menu as $isimenu) :?>
    <div class="card">
      <h2><?=$isimenu ['Kategori']?></h3>
      <h3><?=$isimenu['nama_menu']?></h2>
      <img class="gambar" src="../kumpulan-gambar/<?=$isimenu['nama_menu']?>.jpeg" alt="Maaf yah gambar ga ada">
      <p class="hargalama">Rp <?=$isimenu['hargalama']?></p>
      <?php if($isimenu['hargabaru'] == 'Free') :?>
      
        <p style="color : #127c02cb; font-weight :bold;" class="hargabaru"> <?=$isimenu['hargabaru']?></p>
      
        <?php else :?>
        <p class="hargabaru">Rp. <?=$isimenu['hargabaru']?></p>
        <?php endif ;?>

    </div>
    <?php endforeach;?>
  </div>
</section>
<!-- MENU APPETIZER -->

<section id="appetizer" class="section">
  <h2>Appetizer</h2>

  <div class="menu-grid">
  <?php foreach($menu as $isimenu) :?>
  <?php if ($isimenu ['Kategori'] == 'Appetizer') : ?>
    <div class="card">
      <h2> <?=$isimenu['nama_menu']?> </h2>
      <img class= "gambar"src="../kumpulan-gambar/<?=$isimenu['nama_menu']?>.jpeg"alt="Maaf yah gambar ga ada">
      <p class="hargalama">Rp. <?=$isimenu['hargalama']?></p>
      <p class="hargabaru">Rp. <?=$isimenu['hargabaru']?></p>
    </div>
 <?php endif ;?>
    <?php endforeach ?>
  </div>
</section>
<!-- MENU MAIN COURSE-->

<section id="main-course" class="section">
  <h2>Main Course</h2>

  <div class="menu-grid">
  <?php foreach($menu as $isimenu) :?>
  <?php if ($isimenu ['Kategori'] == 'Main Course') : ?>
    <div class="card">
      <h2> <?=$isimenu['nama_menu']?> </h2>
      <img class="gambar" src="../kumpulan-gambar/<?=$isimenu['nama_menu']?>.jpeg"alt="Maaf yah gambar ga ada">
      <p class="hargalama">Rp. <?=$isimenu['hargalama']?></p>
      <p class="hargabaru">Rp. <?=$isimenu['hargabaru']?></p>
    </div>

     <?php endif ;?>
   <?php endforeach ?>
  </div>
</section>
<!-- MENU MINUMAN -->

<section id="drinks" class="section">
  <h2>Drinks</h2>

  <div class="menu-grid">
  <?php foreach($menu as $isimenu) :?>
  <?php if ($isimenu ['Kategori'] == 'Drinks') : ?>
    <div class="card">
    <h2><?=$isimenu['nama_menu']?></h2>
      <img class="gambar" src="../kumpulan-gambar/<?=$isimenu['nama_menu']?>.jpeg"alt="Maaf yah gambar ga ada">
      <p class="hargalama">Rp. <?=$isimenu['hargalama']?></p>
      
      <?php if($isimenu['hargabaru'] == 'Free') :?>
      <p style="color : #127c02cb; font-weight :bold;"class="hargabaru"><?=$isimenu['hargabaru']?></p>
      <?php else :?>
      <p class="hargabaru">Rp. <?=$isimenu['hargabaru']?></p>
      <?php endif;?>

    </div>
     <?php endif ;?>
   <?php endforeach ?>
  </div>
</section>
<a href="a.html">
<button>pindah ke Javascript</button>
</a>
<footer>
  <p></p>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
