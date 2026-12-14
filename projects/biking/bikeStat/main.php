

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



