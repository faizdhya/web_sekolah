<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .mt-8 {
            margin-top: 8rem;
        }
    </style>
</head>

<body>

    <section>
        <div class="container mt-5">
            <div class="row">
                <div class="col">
                    <h2 class="text-center">GALERI</h2>
                </div>
            </div>
        </div>
    </section>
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
                    <div class="card" style="width: 20rem;">
                        <img src="asset/galeri/<?= $galeri['img'] ?>" class="img-thumbnail border-none" alt="...">
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>