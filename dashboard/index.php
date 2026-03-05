<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mini Dashboard Mahasiswa</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f4f4;
      color: #333;
    }

    .container {
      max-width: 900px;
      margin: 2rem auto;
      background: #fff;
      padding: 1.5rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border-radius: 4px;
    }

    h1 {
      margin-top: 0;
      text-align: center;
    }

    .actions {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .actions form {
      display: flex;
      gap: 0.5rem;
    }

    input[type='text'] {
      padding: 0.4rem;
      border: 1px solid #ccc;
      border-radius: 2px;
    }

    button,
    a.btn {
      padding: 0.5rem 0.8rem;
      background: #007bff;
      color: #fff;
      border: none;
      text-decoration: none;
      border-radius: 2px;
      cursor: pointer;
    }

    button:hover,
    a.btn:hover {
      background: #0056b3;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 0.6rem;
      border: 1px solid #ddd;
      text-align: left;
    }

    tr:nth-child(even) {
      background: #fafafa;
    }

    .message {
      padding: 0.8rem;
      background: #ffefc1;
      border: 1px solid #ffe58a;
      margin-bottom: 1rem;
      border-radius: 2px;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Daftar Mahasiswa</h1>
    <div class="actions">
      <form method="GET" action="index.php">
        <input type="text" name="q" placeholder="Cari nama..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
        <button type="submit">Search</button>
      </form>
      <a href="tambah.php" class="btn">Tambah Mahasiswa</a>
    </div>

    <?php

    // determine API endpoint: read or search
    $url = "http://localhost/api-mahasiswa/api/read.php";
    if (isset($_GET['q']) && $_GET['q'] !== '') {
      $url = "http://localhost/api-mahasiswa/api/search.php?nama=" . urlencode($_GET['q']);
    }

    $data = @file_get_contents($url);
    $records = [];
    if ($data !== false) {
      $result = json_decode($data, true);
      if (isset($result['records'])) {
        $records = $result['records'];
      } elseif (is_array($result)) {
        $records = $result;
      }
    }

    if (count($records) === 0) {
      echo '<div class="message">Data tidak ditemukan.</div>';
    } else {
      echo "<table>
    <tr>
      <th>ID</th>
      <th>NPM</th>
      <th>Nama</th>
      <th>Jurusan</th>
      <th>Aksi</th>
    </tr>";

      foreach ($records as $m) {
        echo "<tr>
<td>" . htmlspecialchars($m['id']) . "</td>
<td>" . htmlspecialchars($m['npm']) . "</td>
<td>" . htmlspecialchars($m['nama']) . "</td>
<td>" . htmlspecialchars($m['jurusan']) . "</td>
<td>
<a href='edit.php?id=" . urlencode($m['id']) . "'>Edit</a> | 
<a href='#' onclick='deleteMhs(" . htmlspecialchars(json_encode($m['id'])) . ");return false;'>Hapus</a>
</td>
</tr>";
      }
      echo "</table>";
    }
    ?>
  </div>

  <script>
    function deleteMhs(id) {
      if (confirm('Apakah Anda yakin ingin menghapus mahasiswa ini?')) {
        fetch('http://localhost/api-mahasiswa/api/delete.php', {
            method: 'DELETE',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({
              id: id
            })
          })
          .then(resp => resp.json())
          .then(data => {
            alert(data.message || 'Selesai');
            location.reload();
          })
          .catch(err => {
            alert('Terjadi kesalahan');
          });
      }
    }
  </script>
</body>

</html>