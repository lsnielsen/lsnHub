


<?php
// Tilpas stien herunder, så den peger på selve lsnHub.db-filen
$dbPath = __DIR__ . '/../data/lsnHub.db'; 

$tables = [];
$selectedTable = $_GET['table'] ?? null;
$tableData = [];
$tableColumns = [];
$customSql = $_POST['sql_query'] ?? '';
$queryMessage = null;
$errorMessage = null;

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Håndter brugerdefineret SQL-forespørgsel
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($customSql))) {
        $stmt = $pdo->prepare($customSql);
        $stmt->execute();

        if (stripos(trim($customSql), 'SELECT') === 0 || stripos(trim($customSql), 'PRAGMA') === 0) {
            $tableData = $stmt->fetchAll();
            if (!empty($tableData)) {
                $tableColumns = array_keys($tableData[0]);
            }
            $queryMessage = 'Forespørgsel udført (' . count($tableData) . ' rækker returneret).';
            $selectedTable = null;
        } else {
            $queryMessage = 'SQL udført. Påvirkede rækker: ' . $stmt->rowCount();
        }
    }

    // Hent alle tabeller i lsnHub.db
    $stmtTables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
    $tableNames = $stmtTables->fetchAll(PDO::FETCH_COLUMN);

    foreach ($tableNames as $name) {
        $count = $pdo->query("SELECT COUNT(*) FROM \"$name\"")->fetchColumn();
        $tables[] = ['name' => $name, 'count' => $count];
    }

    // Hvis en tabel er valgt i menuen (og der ikke lige er kørt en SELECT-query)
    if ($selectedTable && in_array($selectedTable, $tableNames, true) && empty($tableData)) {
        $stmtData = $pdo->query("SELECT * FROM \"$selectedTable\" LIMIT 100");
        $tableData = $stmtData->fetchAll();
        if (!empty($tableData)) {
            $tableColumns = array_keys($tableData[0]);
        } else {
            // Hent kolonnenavne selvom tabellen er tom
            $cols = $pdo->query("PRAGMA table_info(\"$selectedTable\")")->fetchAll();
            $tableColumns = array_column($cols, 'name');
        }
    }
} catch (PDOException $e) {
    $errorMessage = 'Databasefejl: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="da">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Database Manager (lsnHub.db) - lsnHub</title>
  <style>
    :root {
      --bg-color: #f4f6f9;
      --card-bg: #ffffff;
      --primary: #2563eb;
      --primary-hover: #1d4ed8;
      --text-dark: #1f2937;
      --text-muted: #6b7280;
      --border-color: #e5e7eb;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background-color: var(--bg-color);
      color: var(--text-dark);
      margin: 0;
      padding: 0;
      line-height: 1.6;
    }

    header {
      background-color: var(--card-bg);
      padding: 2rem 1rem;
      text-align: center;
      border-bottom: 1px solid var(--border-color);
      position: relative;
    }

    .back-link {
      position: absolute;
      left: 2rem;
      top: 2rem;
      text-decoration: none;
      color: var(--text-muted);
      font-weight: 500;
      font-size: 0.95rem;
    }

    .back-link:hover {
      color: var(--text-dark);
    }

    header h1 {
      margin: 0 0 0.4rem 0;
      font-size: 1.9rem;
    }

    header p {
      margin: 0;
      color: var(--text-muted);
      font-family: monospace;
      font-size: 0.95rem;
    }

    main {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1.5rem;
      display: grid;
      grid-template-columns: 260px 1fr;
      gap: 1.5rem;
      align-items: start;
    }

    .card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 1.5rem;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
      margin-bottom: 1.5rem;
    }

    .card h2 {
      margin-top: 0;
      font-size: 1.15rem;
      margin-bottom: 1rem;
    }

    .table-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .table-list li {
      margin-bottom: 0.4rem;
    }

    .table-list a {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.6rem 0.85rem;
      border-radius: 8px;
      text-decoration: none;
      color: var(--text-dark);
      font-weight: 500;
      transition: background-color 0.15s;
    }

    .table-list a:hover {
      background-color: #f3f4f6;
    }

    .table-list a.active {
      background-color: #eff6ff;
      color: var(--primary);
      font-weight: 600;
    }

    .count-badge {
      background: #e5e7eb;
      color: #374151;
      font-size: 0.75rem;
      padding: 0.15rem 0.5rem;
      border-radius: 9999px;
    }

    textarea {
      width: 100%;
      box-sizing: border-box;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 0.9rem;
      padding: 0.75rem;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      resize: vertical;
      min-height: 90px;
      margin-bottom: 0.75rem;
    }

    .btn-run {
      background-color: var(--primary);
      color: white;
      border: none;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
    }

    .btn-run:hover {
      background-color: var(--primary-hover);
    }

    .alert-error {
      background-color: #fee2e2;
      color: #991b1b;
      padding: 0.85rem 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      border: 1px solid #fecaca;
    }

    .alert-success {
      background-color: #d1fae5;
      color: #065f46;
      padding: 0.85rem 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      border: 1px solid #a7f3d0;
    }

    .table-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 0.9rem;
    }

    th, td {
      padding: 0.7rem 0.85rem;
      border-bottom: 1px solid var(--border-color);
      white-space: nowrap;
    }

    th {
      background-color: #f9fafb;
      color: var(--text-muted);
      font-weight: 600;
      font-size: 0.8rem;
      text-transform: uppercase;
    }

    @media (max-width: 800px) {
      main {
        grid-template-columns: 1fr;
      }
      .back-link {
        position: static;
        display: inline-block;
        margin-bottom: 1rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <a href="frontpage.php" class="back-link">← Tilbage til Mine Værktøjer</a>
    <h1>🗄️ lsnHub Database</h1>
    <p><?php echo htmlspecialchars(realpath($dbPath) ?: $dbPath); ?></p>
  </header>

  <main>
    <!-- Venstre side: Oversigt over tabeller i lsnHub.db -->
    <aside class="card">
      <h2>Tabeller i databasen</h2>
      <?php if (empty($tables)): ?>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Ingen tabeller fundet endnu.</p>
      <?php else: ?>
        <ul class="table-list">
          <?php foreach ($tables as $t): ?>
            <li>
              <a href="?table=<?php echo urlencode($t['name']); ?>" class="<?php echo $selectedTable === $t['name'] ? 'active' : ''; ?>">
                <span><?php echo htmlspecialchars($t['name']); ?></span>
                <span class="count-badge"><?php echo $t['count']; ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </aside>

    <!-- Højre side: SQL-konsol og tabelvisning -->
    <div>
      <?php if ($errorMessage): ?>
        <div class="alert-error"><?php echo htmlspecialchars($errorMessage); ?></div>
      <?php endif; ?>

      <?php if ($queryMessage): ?>
        <div class="alert-success"><?php echo htmlspecialchars($queryMessage); ?></div>
      <?php endif; ?>

      <div class="card">
        <h2>Kør SQL på lsnHub.db</h2>
        <form method="POST">
          <textarea name="sql_query" placeholder="F.eks. SELECT * FROM trips LIMIT 20;"><?php echo htmlspecialchars($customSql); ?></textarea>
          <button type="submit" class="btn-run">Udfør SQL</button>
        </form>
      </div>

      <?php if (!empty($tableColumns)): ?>
        <div class="card">
          <h2><?php echo $selectedTable ? 'Tabel: ' . htmlspecialchars($selectedTable) : 'Resultat'; ?></h2>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <?php foreach ($tableColumns as $col): ?>
                    <th><?php echo htmlspecialchars($col); ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($tableData)): ?>
                  <tr>
                    <td colspan="<?php echo count($tableColumns); ?>" style="color: var(--text-muted);">Tabellen er tom.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($tableData as $row): ?>
                    <tr>
                      <?php foreach ($tableColumns as $col): ?>
                        <td><?php echo htmlspecialchars((string)($row[$col] ?? 'NULL')); ?></td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>

</body>
</html>


