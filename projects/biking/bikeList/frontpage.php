<!DOCTYPE html>
<html lang="da">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
     Alle Ture - Elcykel Pendling
  </title>
</head>
<?php include "style.php"; ?>
<body>

  <header>
    <a href="frontpage.php" class="back-link">← Tilbage til Oversigt</a>
    <h1>📋 Alle Cykelture</h1>
    <p>Oversigt over dine pendlerture og øvrige ruter</p>
  </header>

  <main>

    <!-- Sorterings-/filter-knapper -->
    <div class="filter-container">
      <button class="filter-btn active" onclick="setFilter('all', this)">Alle ture</button>
      <button class="filter-btn" onclick="setFilter('work', this)">🏢 Til/fra arbejde</button>
      <button class="filter-btn" onclick="setFilter('struer', this)">🌉 Holstebro ↔ Struer</button>
      <button class="filter-btn" onclick="setFilter('other', this)">🚴 Øvrige ruter</button>
    </div>

    <!-- Tabel-container -->
    <div class="table-card">
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Dato</th>
              <th>Rute / Type</th>
              <th>Distance</th>
            </tr>
          </thead>
          <tbody id="tripsTableBody">
            <!-- Indhold genereres dynamisk via Rust API -->
          </tbody>
        </table>
      </div>
    </div>

  </main>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> Mine Webapplikationer</p>
  </footer>
  <?php include "scripts.php"; ?>
</body>
</html>


