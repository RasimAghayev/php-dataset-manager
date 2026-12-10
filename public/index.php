<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dataset Manager</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        header { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { color: #2c3e50; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px; }
        .card h2 { margin-bottom: 15px; color: #2c3e50; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .filters { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .filter-group { display: flex; flex-direction: column; gap: 5px; }
        label { font-weight: 500; font-size: 14px; }
        select, input { padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input[type="date"] { width: 100%; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: 500; transition: background 0.2s; }
        .btn-primary { background: #3498db; color: #fff; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #27ae60; color: #fff; }
        .btn-success:hover { background: #229954; }
        .btn-secondary { background: #95a5a6; color: #fff; }
        .btn-secondary:hover { background: #7f8c8d; }
        .btn-group { display: flex; gap: 10px; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; color: #2c3e50; }
        tr:hover { background: #f8f9fa; }
        .pagination { display: flex; justify-content: center; gap: 5px; margin-top: 20px; flex-wrap: wrap; }
        .page-btn { padding: 8px 12px; border: 1px solid #ddd; background: #fff; border-radius: 4px; cursor: pointer; }
        .page-btn.active { background: #3498db; color: #fff; border-color: #3498db; }
        .page-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .stats { display: flex; gap: 20px; margin-bottom: 20px; }
        .stat { background: #fff; padding: 15px 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-value { font-size: 28px; font-weight: bold; color: #3498db; }
        .stat-label { font-size: 14px; color: #7f8c8d; }
        .loading { text-align: center; padding: 40px; color: #7f8c8d; }
        .error { background: #fadbd8; color: #c0392b; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .success { background: #d5f5e3; color: #27ae60; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .age-range { display: flex; gap: 10px; align-items: center; }
        .age-range input { width: 80px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>User Dataset Manager</h1>
            <p>Manage and filter user data from CSV dataset</p>
        </header>

        <div id="messages"></div>

        <div class="stats">
            <div class="stat">
                <div class="stat-value" id="totalUsers">0</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat">
                <div class="stat-value" id="filteredCount">0</div>
                <div class="stat-label">Filtered Results</div>
            </div>
        </div>

        <div class="card">
            <h2>Import Data</h2>
            <p>Import the CSV dataset into the database (run once on first setup)</p>
            <button class="btn btn-primary" id="importBtn" onclick="importData()">Import CSV Data</button>
        </div>

        <div class="card">
            <h2>Filters</h2>
            <div class="filters">
                <div class="filter-group">
                    <label for="categoryFilter">Category</label>
                    <select id="categoryFilter">
                        <option value="">All Categories</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="genderFilter">Gender</label>
                    <select id="genderFilter">
                        <option value="">All Genders</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="birthDateFrom">Birth Date From</label>
                    <input type="date" id="birthDateFrom">
                </div>
                <div class="filter-group">
                    <label for="birthDateTo">Birth Date To</label>
                    <input type="date" id="birthDateTo">
                </div>
                <div class="filter-group">
                    <label for="ageFilter">Exact Age</label>
                    <input type="number" id="ageFilter" min="0" max="120" placeholder="e.g., 25">
                </div>
                <div class="filter-group">
                    <label>Age Range</label>
                    <div class="age-range">
                        <input type="number" id="ageFrom" min="0" max="120" placeholder="From">
                        <span>to</span>
                        <input type="number" id="ageTo" min="0" max="120" placeholder="To">
                    </div>
                </div>
            </div>
            <div class="btn-group">
                <button class="btn btn-primary" onclick="applyFilters()">Apply Filters</button>
                <button class="btn btn-secondary" onclick="clearFilters()">Clear Filters</button>
                <button class="btn btn-success" onclick="exportCsv()">Export CSV</button>
            </div>
        </div>

        <div class="card">
            <h2>Users <span id="resultCount"></span></h2>
            <div id="tableContainer">
                <div class="loading">Click "Apply Filters" or "Import Data" to load users</div>
            </div>
            <div class="pagination" id="pagination"></div>
        </div>
    </div>

    <script>
        const API_BASE = '/api';
        let currentPage = 1;
        let currentPageSize = 20;
        let totalPages = 1;

        async function fetchJSON(url) {
            const response = await fetch(url);
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.error || 'Request failed');
            }
            return data;
        }

        function showMessage(message, type = 'success') {
            const container = document.getElementById('messages');
            container.innerHTML = `<div class="${type}">${message}</div>`;
            setTimeout(() => container.innerHTML = '', 5000);
        }

        async function loadStats() {
            try {
                const data = await fetchJSON(`${API_BASE}/stats`);
                document.getElementById('totalUsers').textContent = data.total_users;
            } catch (e) {
                console.error('Failed to load stats:', e);
            }
        }

        async function loadFilterOptions() {
            try {
                const [categories, genders] = await Promise.all([
                    fetchJSON(`${API_BASE}/categories`),
                    fetchJSON(`${API_BASE}/genders`)
                ]);

                const catSelect = document.getElementById('categoryFilter');
                categories.forEach(cat => {
                    const opt = document.createElement('option');
                    opt.value = cat;
                    opt.textContent = cat;
                    catSelect.appendChild(opt);
                });

                const genSelect = document.getElementById('genderFilter');
                genders.forEach(gen => {
                    const opt = document.createElement('option');
                    opt.value = gen;
                    opt.textContent = gen;
                    genSelect.appendChild(opt);
                });
            } catch (e) {
                console.error('Failed to load filter options:', e);
            }
        }

        function getFilters() {
            const filters = {};
            const category = document.getElementById('categoryFilter').value;
            const gender = document.getElementById('genderFilter').value;
            const birthDateFrom = document.getElementById('birthDateFrom').value;
            const birthDateTo = document.getElementById('birthDateTo').value;
            const age = document.getElementById('ageFilter').value;
            const ageFrom = document.getElementById('ageFrom').value;
            const ageTo = document.getElementById('ageTo').value;

            if (category) filters.category = category;
            if (gender) filters.gender = gender;
            if (birthDateFrom) filters.birth_date_from = birthDateFrom;
            if (birthDateTo) filters.birth_date_to = birthDateTo;
            if (age) filters.age = parseInt(age);
            if (ageFrom) filters.age_from = parseInt(ageFrom);
            if (ageTo) filters.age_to = parseInt(ageTo);

            return filters;
        }

        function buildQueryString(filters, page, pageSize) {
            const params = new URLSearchParams();
            Object.entries(filters).forEach(([key, value]) => {
                params.append(key, value);
            });
            params.append('page', page);
            params.append('page_size', pageSize);
            return params.toString();
        }

        async function loadUsers(page = 1) {
            currentPage = page;
            const filters = getFilters();
            const container = document.getElementById('tableContainer');
            container.innerHTML = '<div class="loading">Loading...</div>';

            try {
                const queryString = buildQueryString(filters, page, currentPageSize);
                const data = await fetchJSON(`${API_BASE}/users?${queryString}`);
                
                renderTable(data.data);
                renderPagination(data.pagination);
                document.getElementById('filteredCount').textContent = data.pagination.total;
                document.getElementById('resultCount').textContent = `(${data.pagination.total} total)`;
            } catch (e) {
                container.innerHTML = `<div class="error">Error: ${e.message}</div>`;
            }
        }

        function renderTable(users) {
            const container = document.getElementById('tableContainer');
            if (!users.length) {
                container.innerHTML = '<div class="loading">No users found</div>';
                return;
            }

            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Birth Date</th>
                            <th>Age</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            users.forEach(user => {
                const birthDate = new Date(user.birth_date);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }

                html += `
                    <tr>
                        <td>${user.id}</td>
                        <td>${escapeHtml(user.category)}</td>
                        <td>${escapeHtml(user.firstname)}</td>
                        <td>${escapeHtml(user.lastname)}</td>
                        <td>${escapeHtml(user.email)}</td>
                        <td>${escapeHtml(user.gender)}</td>
                        <td>${user.birth_date}</td>
                        <td>${age}</td>
                    </tr>
                `;
            });

            html += '</tbody></table>';
            container.innerHTML = html;
        }

        function renderPagination(pagination) {
            totalPages = pagination.total_pages;
            const container = document.getElementById('pagination');
            
            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = '';
            const maxVisible = 5;
            let start = Math.max(1, currentPage - Math.floor(maxVisible / 2));
            let end = Math.min(totalPages, start + maxVisible - 1);
            
            if (end - start + 1 < maxVisible) {
                start = Math.max(1, end - maxVisible + 1);
            }

            if (currentPage > 1) {
                html += `<button class="page-btn" onclick="loadUsers(${currentPage - 1})">« Prev</button>`;
            }

            for (let i = start; i <= end; i++) {
                html += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="loadUsers(${i})">${i}</button>`;
            }

            if (currentPage < totalPages) {
                html += `<button class="page-btn" onclick="loadUsers(${currentPage + 1})">Next »</button>`;
            }

            container.innerHTML = html;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function importData() {
            const btn = document.getElementById('importBtn');
            btn.disabled = true;
            btn.textContent = 'Importing...';

            try {
                const response = await fetch(`${API_BASE}/import`, { method: 'POST' });
                const data = await response.json();
                if (!response.ok) throw new Error(data.error || 'Import failed');
                
                showMessage(`Successfully imported ${data.imported} users!`);
                await loadStats();
                await loadFilterOptions();
                loadUsers(1);
            } catch (e) {
                showMessage(`Import failed: ${e.message}`, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Import CSV Data';
            }
        }

        function applyFilters() {
            loadUsers(1);
        }

        function clearFilters() {
            document.getElementById('categoryFilter').value = '';
            document.getElementById('genderFilter').value = '';
            document.getElementById('birthDateFrom').value = '';
            document.getElementById('birthDateTo').value = '';
            document.getElementById('ageFilter').value = '';
            document.getElementById('ageFrom').value = '';
            document.getElementById('ageTo').value = '';
            loadUsers(1);
        }

        function exportCsv() {
            const filters = getFilters();
            const params = new URLSearchParams();
            Object.entries(filters).forEach(([key, value]) => {
                params.append(key, value);
            });
            window.location.href = `${API_BASE}/users/export?${params.toString()}`;
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', async () => {
            await loadStats();
            await loadFilterOptions();
            loadUsers(1);
        });
    </script>
</body>
</html>