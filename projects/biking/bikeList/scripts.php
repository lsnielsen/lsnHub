


  <script>
    let allTrips = [];
    let currentFilter = 'all';

    // RUST API SETUP
    const USE_DUMMY_DATA = false;
    const RUST_API_URL = 'http://127.0.0.1:8080/api/lsnHub/tables/bike_trips';

    document.addEventListener('DOMContentLoaded', () => {
      fetchTrips();
    });

    async function fetchTrips() {
      if (USE_DUMMY_DATA) {
        allTrips = [
          { id: 1, dato: '2026-11-11', type: 'work',   kilometers: 42.0 },
          { id: 2, dato: '2026-11-08', type: 'struer', kilometers: 30.0 }
        ];
        renderTable();
      } else {
        try {
          const response = await fetch(RUST_API_URL);
          if (!response.ok) throw new Error('Netværksfejl ved hentning af ture');
          const data = await response.json();

          // Sortér nyeste dato øverst
          allTrips = data.sort((a, b) => (b.dato || '').localeCompare(a.dato || ''));
          renderTable();
        } catch (error) {
          console.error('Fejl ved hentning fra Rust API:', error);
          document.getElementById('tripsTableBody').innerHTML = 
            `<tr><td colspan="4" class="empty-msg">Kunne ikke hente data fra API. Fejl: ${error.message}</td></tr>`;
        }
      }
    }

    function setFilter(category, btn) {
      currentFilter = category;
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      renderTable();
    }

    function formatRouteLabel(type) {
      const normalized = (type || '').toLowerCase().trim();
      if (normalized === 'work') return '🏢 Til/fra arbejde';
      if (normalized === 'struer') return '🌉 Holstebro ↔ Struer';
      return `🚴 ${escapeHtml(type || 'Øvrig tur')}`;
    }

    function renderTable() {
      const tbody = document.getElementById('tripsTableBody');
      tbody.innerHTML = '';

      const filtered = allTrips.filter(trip => {
        const type = (trip.type || '').toLowerCase().trim();
        if (currentFilter === 'all') return true;
        if (currentFilter === 'other') return type !== 'work' && type !== 'struer';
        return type === currentFilter;
      });

      if (filtered.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="empty-msg">Ingen ture fundet i denne kategori.</td></tr>';
        return;
      }

      filtered.forEach(trip => {
        const row = document.createElement('tr');
        
        // Formater YYYY-MM-DD til DD-MM-YYYY uden tidszoneforskydning
        const [year, month, day] = (trip.dato || '').split('-');
        const formattedDate = (year && month && day) ? `${day}-${month}-${year}` : (trip.dato || '-');

        const kmFormatted = Number(trip.kilometers || 0).toLocaleString('da-DK', {
          minimumFractionDigits: 1,
          maximumFractionDigits: 1
        });

        row.innerHTML = `
          <td>${escapeHtml(trip.id)}</td>
          <td>${formattedDate}</td>
          <td><strong>${formatRouteLabel(trip.type)}</strong></td>
          <td><span class="badge">${kmFormatted} km</span></td>
        `;
        tbody.appendChild(row);
      });
    }

    function escapeHtml(str) {
      if (str === null || str === undefined) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }
  </script>


