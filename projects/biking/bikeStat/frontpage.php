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

  <main>

    <div id="errorBanner" class="error-banner"></div>

    <!-- Dynamiske årstals-knapper -->
    <div class="filter-container" id="yearButtons">
      <button class="filter-btn active" data-year="all" onclick="fetchStats('all')">Alle år</button>
    </div>

    <!-- Nøgletal -->
    <div class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-icon">🛣️</div>
        <div class="kpi-value" id="kpiDistance">-</div>
        <div class="kpi-label">Samlet distance</div>
        <div class="kpi-sub" id="kpiTripsCount">-</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon">📏</div>
        <div class="kpi-value" id="kpiAvgDistance">-</div>
        <div class="kpi-label">Gns. distance pr. tur</div>
        <div class="kpi-sub" id="kpiWorkCount">-</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon">📅</div>
        <div class="kpi-value" id="kpiAvgPerMonth">-</div>
        <div class="kpi-label">Gns. pr. aktiv måned</div>
        <div class="kpi-sub" id="kpiActiveMonths">-</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-icon">💰</div>
        <div class="kpi-value" id="kpiSaved">-</div>
        <div class="kpi-label">Estimeret besparelse</div>
        <div class="kpi-sub">Beregnet ud fra 1,50 kr./km</div>
      </div>
    </div>

    <!-- Grafer -->
    <div class="charts-grid">
      <div class="chart-card">
        <h2>📈 Kilometer pr. måned</h2>
        <div class="chart-wrapper">
          <canvas id="monthlyKmChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <h2>🔢 Antal ture pr. måned</h2>
        <div class="chart-wrapper">
          <canvas id="monthlyTripsChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <h2>🧭 Fordeling af rutetyper (km)</h2>
        <div class="chart-wrapper">
          <canvas id="routeTypeChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <h2>📆 Kilometer pr. ugedag</h2>
        <div class="chart-wrapper">
          <canvas id="weekdayChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Rekorder -->
    <div class="records-card">
      <h2>🏆 Rekorder & Highlights</h2>
      <div class="records-grid">
        <div class="record-item">
          <div class="record-title">Længste enkelttur</div>
          <div class="record-value" id="recLongest">-</div>
          <div class="record-meta" id="recLongestMeta">-</div>
        </div>

        <div class="record-item">
          <div class="record-title">Bedste måned (distance)</div>
          <div class="record-value" id="recBestMonth">-</div>
          <div class="record-meta" id="recBestMonthMeta">-</div>
        </div>

        <div class="record-item">
          <div class="record-title">Flest ture på én måned</div>
          <div class="record-value" id="recMostTripsMonth">-</div>
          <div class="record-meta" id="recMostTripsMonthMeta">-</div>
        </div>

        <div class="record-item">
          <div class="record-title">Mest aktive ugedag</div>
          <div class="record-value" id="recBestWeekday">-</div>
          <div class="record-meta" id="recBestWeekdayMeta">-</div>
        </div>
      </div>
    </div>

  </main>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> Mine Webapplikationer</p>
  </footer>

  <script>
    const RUST_STATS_URL = 'http://127.0.0.1:8080/api/biking/stats';
    let charts = {};
    let yearButtonsBuilt = false;

    document.addEventListener('DOMContentLoaded', () => {
      fetchStats('all');
    });

    async function fetchStats(year) {
      const errorBanner = document.getElementById('errorBanner');
      errorBanner.style.display = 'none';

      try {
        const url = year === 'all' ? RUST_STATS_URL : `${RUST_STATS_URL}?year=${encodeURIComponent(year)}`;
        const response = await fetch(url);
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const data = await response.json();

        // Byg årstals-knapper første gang data hentes
        if (!yearButtonsBuilt && Array.isArray(data.available_years)) {
          buildYearButtons(data.available_years);
          yearButtonsBuilt = true;
        }

        // Opdater aktiv knap
        document.querySelectorAll('#yearButtons .filter-btn').forEach(btn => {
          btn.classList.toggle('active', btn.dataset.year === year);
        });

        renderKPIs(data);
        renderRecords(data.records);
        renderCharts(data);
      } catch (err) {
        console.error('Fejl ved hentning fra Rust API:', err);
        errorBanner.textContent = `Kunne ikke hente statistik fra Rust API (${RUST_STATS_URL}). Tjek at cargo run kører.`;
        errorBanner.style.display = 'block';
      }
    }

    function buildYearButtons(years) {
      const container = document.getElementById('yearButtons');
      years.forEach(year => {
        const btn = document.createElement('button');
        btn.className = 'filter-btn';
        btn.dataset.year = year;
        btn.textContent = year;
        btn.onclick = () => fetchStats(year);
        container.appendChild(btn);
      });
    }

    function renderKPIs(data) {
      document.getElementById('kpiDistance').textContent = `${fmt(data.total_km)} km`;
      document.getElementById('kpiTripsCount').textContent = `${data.total_trips} ture registreret`;

      document.getElementById('kpiAvgDistance').textContent = `${fmt(data.avg_km_per_trip)} km`;
      document.getElementById('kpiWorkCount').textContent = `${data.work_trips} arbejdsture`;

      document.getElementById('kpiAvgPerMonth').textContent = `${fmt(data.avg_km_per_month)} km`;
      document.getElementById('kpiActiveMonths').textContent = `Fordelt på ${data.active_months} aktive måneder`;

      document.getElementById('kpiSaved').textContent = `${Number(data.estimated_saved_kr).toLocaleString('da-DK')} kr.`;
    }

    function renderRecords(records) {
      if (!records) return;
      document.getElementById('recLongest').textContent = records.longest_trip.value;
      document.getElementById('recLongestMeta').textContent = records.longest_trip.meta;

      document.getElementById('recBestMonth').textContent = records.best_month_km.value;
      document.getElementById('recBestMonthMeta').textContent = records.best_month_km.meta;

      document.getElementById('recMostTripsMonth').textContent = records.most_trips_month.value;
      document.getElementById('recMostTripsMonthMeta').textContent = records.most_trips_month.meta;

      document.getElementById('recBestWeekday').textContent = records.best_weekday.value;
      document.getElementById('recBestWeekdayMeta').textContent = records.best_weekday.meta;
    }

    function renderCharts(data) {
      Object.values(charts).forEach(c => c.destroy());

      const monthLabels = data.monthly.map(m => m.label);
      const monthKm = data.monthly.map(m => m.km);
      const monthTrips = data.monthly.map(m => m.trips);

      // 1. Kilometer pr. måned
      charts.monthlyKm = new Chart(document.getElementById('monthlyKmChart'), {
        type: 'bar',
        data: {
          labels: monthLabels,
          datasets: [{
            label: 'Kilometer',
            data: monthKm,
            backgroundColor: '#10b981',
            borderRadius: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true } }
        }
      });

      // 2. Antal ture pr. måned
      charts.monthlyTrips = new Chart(document.getElementById('monthlyTripsChart'), {
        type: 'line',
        data: {
          labels: monthLabels,
          datasets: [{
            label: 'Antal ture',
            data: monthTrips,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            fill: true,
            tension: 0.3
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
      });

      // 3. Fordeling af rutetyper
      charts.routeType = new Chart(document.getElementById('routeTypeChart'), {
        type: 'doughnut',
        data: {
          labels: data.by_type.map(t => t.label),
          datasets: [{
            data: data.by_type.map(t => t.km),
            backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#8b5cf6']
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: 'bottom' } }
        }
      });

      // 4. Kilometer pr. ugedag
      charts.weekday = new Chart(document.getElementById('weekdayChart'), {
        type: 'bar',
        data: {
          labels: ['Man', 'Tir', 'Ons', 'Tor', 'Fre', 'Lør', 'Søn'],
          datasets: [{
            label: 'Kilometer',
            data: data.weekday_km,
            backgroundColor: '#6366f1',
            borderRadius: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true } }
        }
      });
    }

    function fmt(num) {
      return Number(num).toLocaleString('da-DK', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    }
  </script>

</body>
</html>



