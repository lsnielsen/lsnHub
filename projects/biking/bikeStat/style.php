

<style>
    :root {
      --bg-color: #f4f6f9;
      --card-bg: #ffffff;
      --primary: #10b981;
      --secondary: #3b82f6;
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
      max-width: 1100px;
      margin: 2.5rem auto;
      padding: 0 1.5rem;
    }

    /* Årstals-knapper */
    .filter-container {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
      margin-bottom: 1.75rem;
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

    /* Nøgletal (KPI-kort) */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.25rem;
      margin-bottom: 2rem;
    }

    .kpi-card {
      background: var(--card-bg);
      padding: 1.5rem;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .kpi-icon {
      font-size: 1.6rem;
      margin-bottom: 0.4rem;
    }

    .kpi-value {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-dark);
    }

    .kpi-label {
      color: var(--text-muted);
      font-size: 0.9rem;
    }

    .kpi-sub {
      font-size: 0.8rem;
      color: var(--primary);
      font-weight: 500;
      margin-top: 0.35rem;
    }

    /* Grafer */
    .charts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .chart-card {
      background: var(--card-bg);
      padding: 1.5rem;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .chart-card h2 {
      margin: 0 0 1rem 0;
      font-size: 1.15rem;
    }

    .chart-wrapper {
      position: relative;
      height: 280px;
      width: 100%;
    }

    /* Rekorder */
    .records-card {
      background: var(--card-bg);
      padding: 1.5rem;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .records-card h2 {
      margin: 0 0 1.25rem 0;
      font-size: 1.2rem;
    }

    .records-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 1rem;
    }

    .record-item {
      background-color: #f9fafb;
      padding: 1rem;
      border-radius: 8px;
      border: 1px solid var(--border-color);
    }

    .record-title {
      font-size: 0.8rem;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.04em;
      font-weight: 600;
    }

    .record-value {
      font-size: 1.25rem;
      font-weight: 700;
      margin: 0.25rem 0;
    }

    .record-meta {
      font-size: 0.85rem;
      color: var(--text-muted);
    }

    .error-banner {
      display: none;
      background-color: #fee2e2;
      color: #991b1b;
      padding: 1rem;
      border-radius: 10px;
      border: 1px solid #fecaca;
      margin-bottom: 1.5rem;
      font-weight: 500;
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
      .charts-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>


