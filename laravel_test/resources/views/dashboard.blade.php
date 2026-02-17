@extends('layout')

@section("title", "Dashboard")

@section("content")

@php
@endphp
  <style>
    :root {
  --bg: #f5f7fb;
  --panel: #ffffff;
  --panel-2: #f3f4f6;
  --text: #1f2937;
  --muted: #6b7280;
  --border: #e5e7eb;

  --good: #16a34a;
  --warn: #d97706;
  --bad: #dc2626;
  --link: #2563eb;

  --shadow: 0 10px 25px rgba(0,0,0,0.05);
  --radius: 16px;
  --radius-sm: 12px;
  --gap: 16px;

  --font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
}

* { box-sizing: border-box; }

body {
  margin: 0;
  font-family: var(--font);
  color: var(--text);
  background: var(--bg);
  min-height: 100vh;
}

a {
  color: var(--link);
  text-decoration: none;
}
a:hover { text-decoration: underline; }

.app {
  display: grid;
  grid-template-columns: 260px 1fr;
  min-height: 100vh;
}

/* Sidebar */
.sidebar {
  padding: 18px;
  border-right: 1px solid var(--border);
  background: #ffffff;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: var(--radius-sm);
  background: var(--panel);
  box-shadow: var(--shadow);
  margin-bottom: 18px;
}

.logo {
  width: 36px;
  height: 36px;
  border-radius: 12px;
  background: linear-gradient(135deg, #60a5fa, #34d399);
  display: grid;
  place-items: center;
  font-weight: 800;
  color: white;
}

.brand .meta strong {
  display: block;
  font-size: 14px;
}
.brand .meta span {
  font-size: 12px;
  color: var(--muted);
}

.nav {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-top: 12px;
}

.nav a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 12px;
  color: var(--text);
  border: 1px solid transparent;
}

.nav a.active {
  background: var(--panel-2);
  border-color: var(--border);
  font-weight: 600;
}

.nav a:hover {
  background: var(--panel-2);
  border-color: var(--border);
  text-decoration: none;
}

.sidebar .footer {
  margin-top: 18px;
  padding-top: 16px;
  border-top: 1px solid var(--border);
  color: var(--muted);
  font-size: 12px;
}

/* Main */
.main {
  padding: 18px;
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
}

.topbar {
  display: flex;
  gap: var(--gap);
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
}

.title h1 {
  margin: 0;
  font-size: 20px;
}

.title p {
  margin: 6px 0 0;
  color: var(--muted);
  font-size: 13px;
}

.actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

.search {
  display: flex;
  align-items: center;
  gap: 10px;
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: 999px;
  padding: 10px 12px;
  min-width: 260px;
}

.search input {
  border: 0;
  outline: 0;
  background: transparent;
  color: var(--text);
  width: 100%;
  font-size: 13px;
}

.search input::placeholder {
  color: var(--muted);
}

.btn {
  border: 1px solid var(--border);
  background: var(--panel);
  color: var(--text);
  padding: 10px 14px;
  border-radius: 999px;
  font-size: 13px;
  cursor: pointer;
}

.btn.primary {
  background: #2563eb;
  border-color: #2563eb;
  color: white;
  font-weight: 600;
}

.btn:hover {
  opacity: 0.9;
}

/* Grid */
.grid {
  display: grid;
  grid-template-columns: repeat(12, 1fr);
  gap: var(--gap);
}

.card {
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 14px;
}

.card h3 {
  margin: 0 0 10px;
  font-size: 14px;
  font-weight: 600;
}

/* KPI */
.kpi {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}

.kpi .value {
  font-size: 22px;
  font-weight: 700;
}

.kpi .label {
  font-size: 12px;
  color: var(--muted);
}

.pill {
  font-size: 12px;
  padding: 6px 10px;
  border-radius: 999px;
  border: 1px solid var(--border);
  background: #f9fafb;
}

.pill.good { color: var(--good); }
.pill.warn { color: var(--warn); }
.pill.bad  { color: var(--bad); }

/* Chart */
.chart .bars {
  height: 160px;
  display: grid;
  grid-template-columns: repeat(12, 1fr);
  gap: 8px;
  align-items: end;
  padding: 6px;
  border-radius: 14px;
  background: #f9fafb;
  border: 1px solid var(--border);
}

.bar {
  border-radius: 10px;
  background: linear-gradient(180deg, #60a5fa, #34d399);
  min-height: 18px;
}

.chart .legend {
  display: flex;
  justify-content: space-between;
  font-size: 12px;
  color: var(--muted);
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 14px;
  overflow: hidden;
  border: 1px solid var(--border);
}

th, td {
  padding: 10px 12px;
  font-size: 13px;
  border-bottom: 1px solid var(--border);
}

th {
  background: #f3f4f6;
  font-weight: 600;
}

tr:last-child td { border-bottom: 0; }

.status {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  padding: 6px 10px;
  border-radius: 999px;
  border: 1px solid var(--border);
  background: #f9fafb;
}

.dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
}

.dot.good { background: var(--good); }
.dot.warn { background: var(--warn); }
.dot.bad  { background: var(--bad); }

/* Activity */
.activity {
  display: grid;
  gap: 10px;
}

.activity-item {
  display: flex;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 14px;
  border: 1px solid var(--border);
  background: #f9fafb;
}

.avatar {
  width: 34px;
  height: 34px;
  border-radius: 12px;
  background: #e5e7eb;
  display: grid;
  place-items: center;
  font-weight: 700;
  font-size: 12px;
}

/* Layout spans */
.span-3 { grid-column: span 3; }
.span-5 { grid-column: span 5; }
.span-7 { grid-column: span 7; }
.span-12 { grid-column: span 12; }

@media (max-width: 980px) {
  .app { grid-template-columns: 1fr; }
  .span-3, .span-5, .span-7 { grid-column: span 12; }
  .topbar { flex-direction: column; align-items: stretch; }
}

  </style>

  

<body>
  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="brand">
        <div class="logo">AC</div>
        <div class="meta">
          <strong>Admin</strong>
          <span>v0.1 • Test Dashboard</span>
        </div>
      </div>

      <nav class="nav">
        <a class="active" href="#">
          <span class="icon">🏠</span> Overview
        </a>
        <a href="#"><span class="icon">📦</span> Orders</a>
        <a href="#"><span class="icon">👥</span> Customers</a>
        <a href="#"><span class="icon">📈</span> Analytics</a>
        <a href="#"><span class="icon">⚙️</span> Settings</a>
      </nav>

      <div class="footer">
        Signed in as <strong>demo@test.test</strong><br />
        Data shown here is hardcoded.
      </div>
    </aside>

    <!-- Main -->
    <main class="main">
      <header class="topbar">
        <div class="title">
          <h1>Dashboard</h1>
          <p>Snapshot of key metrics (hardcoded demo data).</p>
        </div>

        <div class="actions">
          <div class="search" role="search">
            <span aria-hidden="true">🔎</span>
            <input type="search" placeholder="Search orders, customers..." />
          </div>
          <button class="btn" type="button">Export</button>
          <button class="btn primary" type="button">New Report</button>
        </div>
      </header>

      <section class="grid">
        <!-- KPI cards -->
        <div class="card span-3">
          <h3>Total Revenue</h3>
          <div class="kpi">
            <div>
              <div class="value">$48,320</div>
              <div class="label">Last 30 days</div>
            </div>
            <div class="pill good">+12.4%</div>
          </div>
        </div>

        <div class="card span-3">
          <h3>Orders</h3>
          <div class="kpi">
            <div>
              <div class="value">1,284</div>
              <div class="label">Last 30 days</div>
            </div>
            <div class="pill good">+5.1%</div>
          </div>
        </div>

        <div class="card span-3">
          <h3>Active Users</h3>
          <div class="kpi">
            <div>
              <div class="value">3,912</div>
              <div class="label">Past 7 days</div>
            </div>
            <div class="pill warn">-1.8%</div>
          </div>
        </div>

        <div class="card span-3">
          <h3>Support Tickets</h3>
          <div class="kpi">
            <div>
              <div class="value">27</div>
              <div class="label">Open right now</div>
            </div>
            <div class="pill bad">+9 new</div>
          </div>
        </div>

        <!-- Chart -->
        <div class="card span-7">
          <h3>Revenue Trend (Demo)</h3>
          <div class="chart">
            <div class="bars" aria-label="Bar chart placeholder">
              <!-- Hardcoded bar heights -->
              <div class="bar" style="height: 35%"></div>
              <div class="bar" style="height: 42%"></div>
              <div class="bar" style="height: 55%"></div>
              <div class="bar" style="height: 48%"></div>
              <div class="bar" style="height: 62%"></div>
              <div class="bar" style="height: 58%"></div>
              <div class="bar" style="height: 70%"></div>
              <div class="bar" style="height: 66%"></div>
              <div class="bar" style="height: 74%"></div>
              <div class="bar" style="height: 60%"></div>
              <div class="bar" style="height: 78%"></div>
              <div class="bar" style="height: 83%"></div>
            </div>
            <div class="legend">
              <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
              <span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
            </div>
          </div>
        </div>

        <!-- Activity -->
        <div class="card span-5">
          <h3>Recent Activity</h3>
          <div class="activity">
            <div class="activity-item">
              <div class="avatar">JD</div>
              <div class="text">
                <div><strong>John Doe</strong> created a new order <a href="#">#A-1042</a>.</div>
                <div class="muted">2 minutes ago • $129.00 • Visa</div>
              </div>
            </div>
            <div class="activity-item">
              <div class="avatar">SM</div>
              <div class="text">
                <div><strong>Sarah M.</strong> updated shipping address for <a href="#">#A-1031</a>.</div>
                <div class="muted">18 minutes ago • AU • Express</div>
              </div>
            </div>
            <div class="activity-item">
              <div class="avatar">OP</div>
              <div class="text">
                <div><strong>Ops Bot</strong> flagged payment review for <a href="#">#A-1019</a>.</div>
                <div class="muted">1 hour ago • Risk: Medium</div>
              </div>
            </div>
            <div class="activity-item">
              <div class="avatar">AR</div>
              <div class="text">
                <div><strong>Alice R.</strong> registered a new account.</div>
                <div class="muted">Today • alice@example.test</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="card span-12">
          <h3>Latest Orders (Demo)</h3>
          <table aria-label="Latest orders table">
            <thead>
              <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Placed</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>#A-1042</td>
                <td>John Doe</td>
                <td>$129.00</td>
                <td>
                  <span class="status"><span class="dot good"></span>Paid</span>
                </td>
                <td>Today 09:14</td>
              </tr>
              <tr>
                <td>#A-1041</td>
                <td>Sarah M.</td>
                <td>$349.00</td>
                <td>
                  <span class="status"><span class="dot warn"></span>Processing</span>
                </td>
                <td>Today 08:37</td>
              </tr>
              <tr>
                <td>#A-1040</td>
                <td>Alice R.</td>
                <td>$79.00</td>
                <td>
                  <span class="status"><span class="dot good"></span>Paid</span>
                </td>
                <td>Yesterday 16:22</td>
              </tr>
              <tr>
                <td>#A-1039</td>
                <td>Michael K.</td>
                <td>$1,249.00</td>
                <td>
                  <span class="status"><span class="dot bad"></span>Refunded</span>
                </td>
                <td>Yesterday 14:05</td>
              </tr>
              <tr>
                <td>#A-1038</td>
                <td>Priya S.</td>
                <td>$219.00</td>
                <td>
                  <span class="status"><span class="dot warn"></span>Pending</span>
                </td>
                <td>Yesterday 11:49</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Quick actions -->
        <div class="card span-12">
          <h3>Quick Actions</h3>
          <div style="display:flex; flex-wrap:wrap; gap:12px;">
            <button class="btn" type="button">Create Order</button>
            <button class="btn" type="button">Add Customer</button>
            <button class="btn" type="button">Generate Invoice</button>
            <button class="btn" type="button">View Reports</button>
            <button class="btn primary" type="button">Open Admin Settings</button>
          </div>
        </div>
      </section>
    </main>
  </div>


@endsection