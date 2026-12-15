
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




