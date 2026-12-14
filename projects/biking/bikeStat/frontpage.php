<!DOCTYPE html>
<html lang="da">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Statistik & Grafer - Elcykel Pendling</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php include "style.php"; ?>
</head>
<body>

<header>
    <a href="frontpage.php" class="back-link">← Tilbage til Cykling</a>
    <h1>📊 Statistik & Grafer</h1>
    <p>Beregnet af Rust-API ud fra dine ture i lsnHub.db</p>
  </header>

    <?php include "main.php"; ?>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> Mine Webapplikationer</p>
  </footer>

    <?php include "script.php"; ?>

</body>
</html>



