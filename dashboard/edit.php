<?php

$id = $_GET['id'];

$data = file_get_contents("http://localhost/api-mahasiswa/api/read.php");
$result = json_decode($data, true);

foreach ($result["records"] as $m) {
  if ($m['id'] == $id) {
    $data_mhs = $m;
  }
}

if (isset($_POST['submit'])) {

  $data = [
    "id" => $id,
    "npm" => $_POST['npm'],
    "nama" => $_POST['nama'],
    "jurusan" => $_POST['jurusan']
  ];

  $options = [
    "http" => [
      "header" => "Content-Type: application/json",
      "method" => "PUT",
      "content" => json_encode($data)
    ]
  ];

  $context = stream_context_create($options);

  file_get_contents("http://localhost/api-mahasiswa/api/update.php", false, $context);

  header("Location:index.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Mahasiswa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      color: #333;
    }

    .container {
      max-width: 500px;
      margin: 3rem auto;
      background: #fff;
      padding: 1.5rem;
      border-radius: 4px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    h2 {
      margin-top: 0;
    }

    label {
      display: block;
      margin: 0.5rem 0 0.2rem;
    }

    input[type="text"] {
      width: 100%;
      padding: 0.4rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 2px;
    }

    button,
    a.btn {
      padding: 0.5rem 0.8rem;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 2px;
      text-decoration: none;
      cursor: pointer;
    }

    button:hover,
    a.btn:hover {
      background: #0056b3;
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Edit Mahasiswa</h2>
    <form method="POST">
      <label for="npm">NPM</label>
      <input type="text" name="npm" id="npm" value="<?= htmlspecialchars($data_mhs['npm']) ?>" required>

      <label for="nama">Nama</label>
      <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($data_mhs['nama']) ?>" required>

      <label for="jurusan">Jurusan</label>
      <input type="text" name="jurusan" id="jurusan" value="<?= htmlspecialchars($data_mhs['jurusan']) ?>" required>

      <button type="submit" name="submit">Update</button>
      <a href="index.php" class="btn" style="margin-left:0.5rem;">Batal</a>
    </form>
  </div>
</body>

</html>