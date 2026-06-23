    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Professional Theme Toggle -->
    <script>
      (function() {
        const toggle = document.getElementById('theme-toggle');
        const html = document.documentElement;

        // Load saved theme
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
          html.setAttribute('data-theme', savedTheme);
          updateIcon(savedTheme);
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
          html.setAttribute('data-theme', 'dark');
          updateIcon('dark');
        }

        if (toggle) {
          toggle.addEventListener('click', () => {
            const current = html.getAttribute('data-theme') || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            updateIcon(next);
          });
        }

        function updateIcon(theme) {
          if (!toggle) return;
          const icon = toggle.querySelector('i');
          if (icon) {
            icon.className = theme === 'dark' 
              ? 'bi bi-sun-fill' 
              : 'bi bi-moon-stars-fill';
          }
        }

        // Table filtering helper
        window.filterTable = function(inputId, tableId) {
          const input = document.getElementById(inputId);
          const table = document.getElementById(tableId);
          if (!input || !table) return;

          input.addEventListener('input', () => {
            const term = input.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
              const text = row.textContent.toLowerCase();
              row.style.display = text.includes(term) ? '' : 'none';
            });
          });
        };

        // Simple table sorting
        window.makeTableSortable = function(tableId) {
          const table = document.getElementById(tableId);
          if (!table) return;

          const headers = table.querySelectorAll('thead th');
          headers.forEach((header, index) => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', () => {
              const tbody = table.querySelector('tbody');
              const rows = Array.from(tbody.querySelectorAll('tr'));
              const isAsc = header.classList.contains('sort-asc');
              
              rows.sort((a, b) => {
                const aText = a.children[index]?.textContent.trim() || '';
                const bText = b.children[index]?.textContent.trim() || '';
                
                if (!isNaN(aText) && !isNaN(bText)) {
                  return isAsc ? parseFloat(bText) - parseFloat(aText) : parseFloat(aText) - parseFloat(bText);
                }
                return isAsc ? bText.localeCompare(aText) : aText.localeCompare(bText);
              });

              rows.forEach(row => tbody.appendChild(row));
              
              headers.forEach(h => h.classList.remove('sort-asc', 'sort-desc'));
              header.classList.add(isAsc ? 'sort-desc' : 'sort-asc');
            });
          });
        };
      })();
    </script>
  </body>
</html>
