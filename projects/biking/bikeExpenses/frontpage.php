<!DOCTYPE html>
<html lang="da">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Udgifter & Vedligehold - Elcykel</title>
  <?php include "style.php"; ?>
</head>
<body>
  <?php include "header.php"; ?>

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




