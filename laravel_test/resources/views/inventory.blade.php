@extends('layout')

@section("title", "Inventory")

@section("content")

@php
@endphp
<style>
:root {
  --bg: #f5f7fb;
  --panel: #ffffff;
  --border: #e5e7eb;
  --text: #1f2937;
  --muted: #6b7280;
  --primary: #2563eb;
  --good: #16a34a;
  --warn: #d97706;
  --bad: #dc2626;
  --shadow: 0 10px 25px rgba(0,0,0,0.05);
}

* { box-sizing: border-box; }

body {
  margin: 0;
  font-family: ui-sans-serif, system-ui, -apple-system;
  background: var(--bg);
  color: var(--text);
}

.container {
  max-width: 1200px;
  margin: 40px auto;
  padding: 0 20px;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.header h1 {
  margin: 0;
  font-size: 22px;
}

.actions {
  display: flex;
  gap: 10px;
}

.btn {
  padding: 8px 14px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: var(--panel);
  cursor: pointer;
  font-size: 14px;
}

.btn.primary {
  background: var(--primary);
  border-color: var(--primary);
  color: white;
}

.btn.danger {
  background: #fee2e2;
  border-color: #fecaca;
  color: var(--bad);
}

.search-bar {
  margin-bottom: 15px;
}

.search-bar input {
  width: 320px;
  padding: 8px 12px;
  border-radius: 8px;
  border: 1px solid var(--border);
}

.card {
  background: var(--panel);
  border-radius: 12px;
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  padding: 12px 14px;
  text-align: left;
  font-size: 14px;
}

th {
  background: #f3f4f6;
  font-weight: 600;
}

tr {
  border-bottom: 1px solid var(--border);
}

tr:last-child {
  border-bottom: none;
}

.badge {
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
}

.badge.good {
  background: #dcfce7;
  color: var(--good);
}

.badge.warn {
  background: #fef3c7;
  color: var(--warn);
}

.badge.bad {
  background: #fee2e2;
  color: var(--bad);
}

.actions-cell {
  display: flex;
  gap: 6px;
}

.pagination {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 14px;
  font-size: 13px;
  color: var(--muted);
}

.page-btn {
  padding: 6px 10px;
  border-radius: 6px;
  border: 1px solid var(--border);
  background: white;
  cursor: pointer;
}

.page-btn.active {
  background: var(--primary);
  border-color: var(--primary);
  color: white;
}

@media (max-width: 900px) {
  table {
    font-size: 13px;
  }
  .search-bar input {
    width: 100%;
  }
}
</style>
</head>

<body>

<div class="container">

  <div class="header">
    <h1>Inventory Management</h1>
    <div class="actions">
      <button class="btn">Export CSV</button>
      <button class="btn primary">Add Item</button>
    </div>
  </div>

  <div class="search-bar">
    <input type="text" placeholder="Search inventory...">
  </div>

  <div class="card">
    <table>
      <thead>
        <tr>
          <th>SKU</th>
          <th>Product</th>
          <th>Category</th>
          <th>Supplier</th>
          <th>Unit Cost</th>
          <th>Qty</th>
          <th>Reorder</th>
          <th>Total Value</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>

        <tr>
          <td>INV-1001</td>
          <td>Wireless Mouse</td>
          <td>Electronics</td>
          <td>LogiTech</td>
          <td>$18.00</td>
          <td>134</td>
          <td>20</td>
          <td>$2,412.00</td>
          <td><span class="badge good">In Stock</span></td>
          <td class="actions-cell">
            <button class="btn">Edit</button>
            <button class="btn danger">Delete</button>
          </td>
        </tr>

        <tr>
          <td>INV-1002</td>
          <td>Mechanical Keyboard</td>
          <td>Electronics</td>
          <td>KeyPro</td>
          <td>$55.00</td>
          <td>52</td>
          <td>15</td>
          <td>$2,860.00</td>
          <td><span class="badge good">In Stock</span></td>
          <td class="actions-cell">
            <button class="btn">Edit</button>
            <button class="btn danger">Delete</button>
          </td>
        </tr>

        <tr>
          <td>INV-1003</td>
          <td>Office Chair</td>
          <td>Furniture</td>
          <td>ComfortCo</td>
          <td>$120.00</td>
          <td>8</td>
          <td>10</td>
          <td>$960.00</td>
          <td><span class="badge warn">Reorder Soon</span></td>
          <td class="actions-cell">
            <button class="btn">Edit</button>
            <button class="btn danger">Delete</button>
          </td>
        </tr>

        <tr>
          <td>INV-1004</td>
          <td>USB-C Hub</td>
          <td>Accessories</td>
          <td>TechSource</td>
          <td>$25.00</td>
          <td>0</td>
          <td>25</td>
          <td>$0.00</td>
          <td><span class="badge bad">Out of Stock</span></td>
          <td class="actions-cell">
            <button class="btn">Edit</button>
            <button class="btn danger">Delete</button>
          </td>
        </tr>

        <tr>
          <td>INV-1005</td>
          <td>Desk Lamp</td>
          <td>Home</td>
          <td>BrightLite</td>
          <td>$22.00</td>
          <td>23</td>
          <td>10</td>
          <td>$506.00</td>
          <td><span class="badge good">In Stock</span></td>
          <td class="actions-cell">
            <button class="btn">Edit</button>
            <button class="btn danger">Delete</button>
          </td>
        </tr>

      </tbody>
    </table>

    <div class="pagination">
      <div>Showing 1–5 of 28 items</div>
      <div>
        <button class="page-btn">1</button>
        <button class="page-btn active">2</button>
        <button class="page-btn">3</button>
      </div>
    </div>

  </div>

</div>
@endsection