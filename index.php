<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | LMS UBG</title>
  <link rel="stylesheet" href="assets/style.css">
  <script>
    function toggle(id) {
      const el = document.getElementById(id);
      el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
  </script>
</head>
<body>
  <nav class="navbar"> 
    <div class="navbar-left"> 
      <span class="brand">LMS UBG</span>
      <a href="#" class="active">Home</a>
    </div>
    <div class="navbar-right"> 
      <a href="login.php">Log in</a>
    </div>
  </nav>

  <div class="container"> 
    <h1>LMS Universitas Bumigora</h1>
    <h2>Course categories</h2>
    <ul class="category-list"> 
      <li><strong onclick="toggle('ubg')" style="cursor:pointer">Universitas Bumigora</strong> 
        <ul id="ubg">
          <li onclick="toggle('teknik')" style="cursor:pointer">▶ Fakultas Teknik
            <ul id="teknik" style="display:none"> 
              <li>➤ S1 Ilmu Komputer</li>
              <li>➤ S1 Teknologi Informasi</li>
              <li>➤ D3 Rekayasa Perangkat Lunak Aplikasi</li>
              <li>➤ D3 Sistem Informasi</li>
              <li>➤ S1 Rekayasa Perangkat Lunak</li>
              <li>➤ S1 Teknologi Pangan</li>
            </ul>
          </li>
          <li onclick="toggle('seni')" style="cursor:pointer">▶ Fakultas Seni Dan Desain
            <ul id="seni" style="display:none">
              <li>➤ S1 Desain Komunikasi Visual</li>
              <li>➤ S1 Seni Pertunjukan</li>
            </ul>
          </li>
          <li onclick="toggle('kesehatan')" style="cursor:pointer">▶ Fakultas Kesehatan
            <ul id="kesehatan" style="display:none">
              <li>➤ S1 Gizi</li>
              <li>➤ S1 Farmasi</li>
            </ul>
          </li>
          <li onclick="toggle('hukum')" style="cursor:pointer">▶ Fakultas Humaniora, Hukum & Pariwisata
            <ul id="hukum" style="display:none">
              <li>➤ S1 Sastra Inggris</li>
              <li>➤ S1 Pariwisata</li>
              <li>➤ S1 Hukum</li>
            </ul>
          </li>
          <li onclick="toggle('ekonomi')" style="cursor:pointer">▶ Ekonomi Dan Bisnis
            <ul id="ekonomi" style="display:none">
              <li>➤ S1 Manajemen</li>
              <li>➤ S1 Akuntansi</li>
              <li>➤ S1 Bisnis Digital</li>
            </ul>
          </li>
          <li onclick="toggle('pendidikan')" style="cursor:pointer">▶ Fakultas Pendidikan
            <ul id="pendidikan" style="display:none">
              <li>➤ S1 Pendidikan Teknologi Informasi</li>
              <li>➤ S1 Pendidikan Kepelatihan Olahraga</li>
            </ul>
          </li>
          <li onclick="toggle('pascasarjana')" style="cursor:pointer">▶ Pascasarjana
            <ul id="pascasarjana" style="display:none">
              <li>➤ Pelatihan (40)</li>
            </ul>
          </li>
          <li>▶ Kedokteran</li>
          <li>▶ TES PMB</li>
          <li>▶ Angket (1)</li>
        </ul>
      </li>
    </ul>
  </div>
</body>
</html>
