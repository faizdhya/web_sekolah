<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMKN 4 Tasikmalaya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <section>
    <div class="container-fluid p-0">
      <img src="asset\3.JPG" class="foto" alt="Banner">
    </div>
  </section>

  <section>
    <div class="container text-center py-5">
      <div class="row justify-content-between g-3">
        <?php
        $icon_statistik = [
          // Guru
          '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto d-block">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
        </svg>',
          // Siswa
          '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto d-block">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
        </svg>',
          // Ekstrakulikuler
          '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto d-block">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904a4.875 4.875 0 0 1-.59-1.591c-.083-.404.243-.813.663-.813h4.228c.42 0 .746.41.663.813a4.876 4.876 0 0 1-.59 1.591m-3.142 0a2.25 2.25 0 0 0 3.142 0M8.625 6.75h6.75m-7.5 3h8.25M10.5 3.75h3a2.25 2.25 0 0 1 2.25 2.25v12a2.25 2.25 0 0 1-2.25 2.25h-3a2.25 2.25 0 0 1-2.25-2.25v-12A2.25 2.25 0 0 1 10.5 3.75Z" />
        </svg>',
          // Staff TU
          '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mx-auto d-block">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>',
        ];

        $jmlh_statistik = ['82', '1500', '18', '10'];
        $nama_statistik = ['Guru', 'Siswa', 'Ekstrakulikuler', 'Staff TU'];

        for ($i = 0; $i < count($icon_statistik); $i++) {
        ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex justify-content-center mb-2">
            <div class="card-s rounded-3 shadow py-2" style="width: 18rem;">
              <div class="icon my-2" style="margin-inline-start: 7.7rem;">
                <?= $icon_statistik[$i] ?>
              </div>
              <div class="card-body py-1">
                <h5 class="card-title mb-1"><?= $jmlh_statistik[$i] ?></h5>
                <p class="mb-0"><?= $nama_statistik[$i] ?></p>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>

  <h2 class="text-center">
    Galeri
  </h2>

  <section class="mt-5">
        <div class="container">
          <?php $galeris = [
           ["img" => 'p.jpg'],
            ["img" => 'js.jpg'],
            ["img" => 'mbg.jpg'],
            ["img" => 'guru.jpg'],
            ["img" => 'guru1.jpg'],
            ["img" => 'kgtn.jpg'],
          ]?>
            <div class="row gap-5 justify-content-evenly">
              <?php foreach ($galeris as $galeri): ?>
                <div class="col-sm-3">
                    <div class="card shadow" style="width: 20rem;">
                        <img src="asset/galeri/<?= $galeri['img'] ?>" class="card-img-top" alt="...">
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>

  <section>
    <div class="container mt-5">
      <div class="row">
        <div class="col">
          <h2 class="text-center">Berita</h2>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container mt-5">
      <?php $beritas = [
        [
          "link" => "#",
          "img" => "berita1.jpg",
          "judul" => "Cegah Geng Motor, SMKN di Tasikmalaya Luncurkan Ekstrakurikuler Unik",
          "desk" => "Sekolah Menengah Kejuruan Negeri (SMKN) 4 Kota Tasikmalaya, meluncurkan program ekstrakurikuler unik, yakni keselamatan berkendara atau safety riding bagi para siswanya mulai tahun ini."
        ],
        [
          "link" => "https://tasikmalaya.inews.id/read/502735/polsek-cibeureum-sosialisasikan-larangan-knalpot-brong-dan-geng-motor-di-smkn-4-kota-tasikmalaya",
          "img" => "berita2.jpg",
          "judul" => "Polsek Cibeureum Sosialisasikan Larangan Knalpot Brong dan Geng Motor di SMKN 4 Kota Tasikmalaya",
          "desk" => "Kapolsek Cibeureum, AKP Nurrozi, kembali mengambil langkah preventif dengan memberikan penyuluhan kepada siswa-siswi SMKN 4 Kota Tasikmalaya terkait larangan penggunaan knalpot brong dan aktivitas geng motor."
        ],
      ];
      ?>
      <?php foreach ($beritas as $berita): ?>
        <div class="row justify-content-center shadow mt-5">
          <div class="col-4">
            <a href="<?= $berita['link']; ?>" target="_blank">
              <img src="asset/berita/<?= $berita['img']; ?>" class=" img-thumbnail border-none ">
            </a>
          </div>
          <div class="col-8">
            <a href="<?= $berita['link']; ?>" target="_blank" class="text-decoration-none text-dark" >
              <h4><?= $berita['judul']; ?></h4>
              <p><?= $berita['desk']; ?></p>
            </a>
          </div>
        </div>
      <?php endforeach ?>
    </div>
  </section>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
\