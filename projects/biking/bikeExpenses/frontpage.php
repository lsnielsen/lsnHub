<!DOCTYPE html>
<html lang="da">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Udgifter & Vedligehold - Elcykel</title>
  <style>
    :root {
      --bg-color: #f4f6f9;
      --card-bg: #ffffff;
      --primary: #10b981;
      --primary-hover: #059669;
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
      padding: 2.5rem 1rem;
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
      margin: 0 0 0.5rem 0;
      font-size: 2rem;
    }

    header p {
      margin: 0;
      color: var(--text-muted);
    }

    main {
      max-width: 950px;
      margin: 2.5rem auto;
      padding: 0 1.5rem;
    }

    /* Nøgletal */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.25rem;
      margin-bottom: 1.75rem;
    }

    .kpi-card {
      background: var(--card-bg);
      padding: 1.35rem;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .kpi-icon {
      font-size: 1.5rem;
      margin-bottom: 0.35rem;
    }

    .kpi-value {
      font-size: 1.6rem;
      font-weight: 700;
      color: var(--text-dark);
    }

    .kpi-label {
      color: var(--text-muted);
      font-size: 0.88rem;
    }

    .kpi-sub {
      font-size: 0.8rem;
      color: var(--primary);
      font-weight: 500;
      margin-top: 0.25rem;
    }

    /* Filter Knapper */
    .filter-container {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
      background: var(--card-bg);
      padding: 1rem;
      border-radius: 12px;
      border: 1px solid var(--border-color);
    }

    .filter-btn {
      background-color: #f3f4f6;
      border: 1px solid var(--border-color);
      color: var(--text-dark);
      padding: 0.5rem 1rem;
      border-radius: 8px;
      font-weight: 500;
      font-size: 0.9rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .filter-btn:hover {
      background-color: #e5e7eb;
    }

    .filter-btn.active {
      background-color: var(--primary);
      color: white;
      border-color: var(--primary);
    }

    /* Tabel */
    .table-card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
      border: 1px solid var(--border-color);
    }

    .table-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    th, td {
      padding: 0.85rem 1rem;
      border-bottom: 1px solid var(--border-color);
    }

    th {
      color: var(--text-muted);
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover td {
      background-color: #f9fafb;
    }

    .price-cell {
      font-weight: 600;
      text-align: right;
      white-space: nowrap;
    }

    th.price-header {
      text-align: right;
    }

    .badge {
      display: inline-block;
      padding: 0.2rem 0.6rem;
      border-radius: 9999px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .badge-purchase {
      background-color: #dbeafe;
      color: #1e40af;
    }

    .badge-maintenance {
      background-color: #fef3c7;
      color: #92400e;
    }

    .empty-msg {
      text-align: center;
      padding: 2rem;
      color: var(--text-muted);
    }

    footer {
      text-align: center;
      padding: 2rem;
      color: var(--text-muted);
      font-size: 0.9rem;
    }

    @media (max-width: 600px) {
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
    <a href="frontpage.php" class="back-link">← Tilbage til Cykling</a>
    <h1>💰 Udgifter & Vedligehold</h1>
    <p>Samlet overblik over anskaffelse og reparationer på elcyklen</p>
  </header>

  <main>

    <!-- Nøgletal -->
    <div class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-icon">💳</div>
        <div class="kpi-value" id="kpiTotal">-</div>
        <div class="kpi-label">Samlede udgifter</div>
        <div class="kpi-sub" id="kpiCount">-</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon">🚲</div>
        <div class="kpi-value" id="kpiPurchase">-</div>
        <div class="kpi-label">Indkøb af cykel</div>
        <div class="kpi-sub">Engangsudgift</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon">🔧</div>
        <div class="kpi-value" id="kpiMaintenance">-</div>
        <div class="kpi-label">Drift & reparationer</div>
        <div class="kpi-sub" id="kpiMaintCount">-</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon">📏</div>
        <div class="kpi-value" id="kpiCostPerKm">-</div>
        <div class="kpi-label">Vedligehold pr. km</div>
        <div class="kpi-sub" id="kpiTotalKmSub">Henter kilometer...</div>
      </div>
    </div>

    <!-- Filterknapper -->
    <div class="filter-container">
      <button class="filter-btn active" onclick="setFilter('all', this)">Alle poster</button>
      <button class="filter-btn" onclick="setFilter('maintenance', this)">🔧 Kun reparation & drift</button>
      <button class="filter-btn" onclick="setFilter('punktering', this)">🛞 Punkteringer</button>
      <button class="filter-btn" onclick="setFilter('purchase', this)">🚲 Cykelkøb</button>
    </div>

    <!-- Tabel -->
    <div class="table-card">
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Dato</th>
              <th>Beskrivelse</th>
              <th>Kategori</th>
              <th class="price-header">Beløb</th>
            </tr>
          </thead>
          <tbody id="expensesTableBody"></tbody>
        </table>
      </div>
    </div>

  </main>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> Mine Webapplikationer</p>
  </footer>

  <script>
    const EXPENSES_API_URL = 'http://127.0.0.1:8080/api/lsnHub/tables/bike_expenses';
    const TRIPS_API_URL    = 'http://127.0.0.1:8080/api/lsnHub/tables/bike_trips';

    let allExpenses = [];
    let currentFilter = 'all';

    document.addEventListener('DOMContentLoaded', loadData);

    async function loadData() {
      try {
        const [expRes, tripsRes] = await Promise.all([
          fetch(EXPENSES_API_URL),
          fetch(TRIPS_API_URL).catch(() => null)
        ]);

        if (!expRes.ok) throw new Error(`HTTP ${expRes.status}`);
        allExpenses = await expRes.json();

        let totalKm = 0;
        if (tripsRes && tripsRes.ok) {
          const trips = await tripsRes.json();
          totalKm = trips.reduce((sum, t) => sum + (Number(t.kilometers) || 0), 0);
        }

        updateKPIs(totalKm);
        renderTable();
      } catch (error) {
        console.error('Fejl ved hentning af udgifter:', error);
        document.getElementById('expensesTableBody').innerHTML =
          `<tr><td colspan="5" class="empty-msg">Kunne ikke hente data fra Rust API (${EXPENSES_API_URL}). Tjek at cargo run kører.</td></tr>`;
      }
    }

    function updateKPIs(totalKm) {
      const total = allExpenses.reduce((s, e) => s + Number(e.price), 0);
      const purchase = allExpenses
        .filter(e => e.category === 'purchase')
        .reduce((s, e) => s + Number(e.price), 0);
      const maintItems = allExpenses.filter(e => e.category !== 'purchase');
      const maintenance = maintItems.reduce((s, e) => s + Number(e.price), 0);

      document.getElementById('kpiTotal').textContent = `${fmtKr(total)} kr.`;
      document.getElementById('kpiCount').textContent = `${allExpenses.length} poster registreret`;

      document.getElementById('kpiPurchase').textContent = `${fmtKr(purchase)} kr.`;

      document.getElementById('kpiMaintenance').textContent = `${fmtKr(maintenance)} kr.`;
      document.getElementById('kpiMaintCount').textContent = `${maintItems.length} reparationer/dele`;

      if (totalKm > 0) {
        const krPerKm = maintenance / totalKm;
        document.getElementById('kpiCostPerKm').textContent = `${krPerKm.toFixed(2).replace('.', ',')} kr.`;
        document.getElementById('kpiTotalKmSub').textContent = `Ud fra ${totalKm.toLocaleString('da-DK', { maximumFractionDigits: 0 })} kørte km`;
      } else {
        document.getElementById('kpiCostPerKm').textContent = '-';
        document.getElementById('kpiTotalKmSub').textContent = 'Ingen km-data fundet';
      }
    }

    function setFilter(filter, btn) {
      currentFilter = filter;
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      renderTable();
    }

    function renderTable() {
      const tbody = document.getElementById('expensesTableBody');
      tbody.innerHTML = '';

      const filtered = allExpenses.filter(item => {
        if (currentFilter === 'all') return true;
        if (currentFilter === 'punktering') {
          return item.description.toLowerCase().includes('punktering');
        }
        return item.category === currentFilter;
      });

      // Sortér nyeste dato øverst, og poster uden dato nederst i id-rækkefølge
      filtered.sort((a, b) => {
        if (a.dato && b.dato) return b.dato.localeCompare(a.dato) || b.id - a.id;
        if (a.dato) return -1;
        if (b.dato) return 1;
        return a.id - b.id;
      });

      if (filtered.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="empty-msg">Ingen udgifter matcher filteret.</td></tr>';
        return;
      }

      filtered.forEach(item => {
        let formattedDate = '<span style="color: var(--text-muted);">Ikke angivet</span>';
        if (item.dato) {
          const [y, m, d] = item.dato.split('-');
          formattedDate = `${d}-${m}-${y}`;
        }

        const badge = item.category === 'purchase'
          ? '<span class="badge badge-purchase">🚲 Cykelkøb</span>'
          : '<span class="badge badge-maintenance">🔧 Vedligehold</span>';

        const row = document.createElement('tr');
        row.innerHTML = `
          <td style="color: var(--text-muted);">${item.id}</td>
          <td>${formattedDate}</td>
          <td><strong>${escapeHtml(item.description)}</strong></td>
          <td>${badge}</td>
          <td class="price-cell">${fmtKr(item.price)} kr.</td>
        `;
        tbody.appendChild(row);
      });
    }

    function fmtKr(val) {
      return Number(val).toLocaleString('da-DK', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }
  </script>

</body>
</html>




