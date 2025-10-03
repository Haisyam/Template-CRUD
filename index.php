<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
  <div class="mx-auto max-w-7xl py-10">
    <h1>INI ADALAH HALAMAN DEPAN WEBSITE</h1>
    <a href="dashboard.php" class="bg-blue-500 rounded-lg px-4 py-2">Ke Dashboard</a>

    <?php
    include 'db.php';

    $sql = "SELECT * FROM produk ORDER BY created_at DESC";
    $result = $conn->query($sql);
    ?>
    <div class="grid grid-cols-3 gap-4">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="border p-4">
            <img src="gambar/<?= htmlspecialchars($row['gambar']) ?>" />
            <h1><?= htmlspecialchars($row['nama']) ?></h1>
            <p><?= htmlspecialchars($row['deskripsi']) ?></p>
            <button class="bg-blue-500 rounded-lg px-4 py-2">Beli</button>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center text-gray-500">Belum ada data!</p>
      <?php endif; ?>
    </div>
    <?php $conn->close(); ?>
  </div>
</body>

</html>