<?php
require_once 'includes/auth.php';
require_page_login();
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <title>Orders | Aegisnet application</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8fff8; }
    .sidebar { min-height: 100vh; background: #212529; display: flex; flex-direction: column; }
    .sidebar .nav-link { color: #fff; }
    .sidebar .nav-link.active { background: #28a745; color: #fff; }
    .logo-img { max-height: 50px; }
    .sidebar ul { flex: 1 1 auto; }
    .sidebar .sidebar-footer { margin-top: auto; }
    .table-status-shipped { background: #c6efce !important; color: #212529 !important; }
    .table-status-packed { background: #ecd9c6 !important; color: #212529 !important; }
    .table-hover tbody tr:hover { background: #e3ffe3; }
    .btn-success { background-color: #28a745; }
    .modal-header { background: #28a745; color: #fff; }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <nav class="col-md-2 d-none d-md-block sidebar py-4">
      <div class="text-center mb-2">
        <img src="assets/logo_en.jpg" class="logo-img" alt="company_logo">
      </div>
      <div class="text-center mb-3">
        <span class="text-light small">Logged in as:<br>
          <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>
        </span>
      </div>
      <ul class="nav flex-column">
        <li class="nav-item mb-2">
          <a class="nav-link active" href="orders.php">Orders</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="products.php">Products</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="materials.php">Materials</a>
        </li>
      </ul>
      <div class="sidebar-footer text-center mt-4">
        <a href="logout.php" class="btn btn-outline-danger w-75">Logout</a>
      </div>
    </nav>
    <!-- Main Content -->
    <main class="col-md-10 ms-sm-auto px-4 py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Customer Orders</h2>
        <div>
          <button class="btn btn-success me-2" onclick="exportTableToCSV('orders.csv', 'ordersTable')">CSV Export</button>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addOrderModal">+ New order</button>
        </div>
      </div>
      <!-- Search/Filter -->
      <form id="filterForm" class="row g-3 mb-3">
        <div class="col-md-3">
          <input type="text" class="form-control" name="search" placeholder="Search by article number or name...">
        </div>
        <div class="col-md-2">
          <input type="date" class="form-control" name="from">
        </div>
        <div class="col-md-2">
          <input type="date" class="form-control" name="to">
        </div>
        <div class="col-md-2">
          <button class="btn btn-outline-success w-100">Filter</button>
        </div>
      </form>
      <div class="table-responsive">
        <table id="ordersTable" class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th onclick="sortOrders('beleg')">Order</th>
              <th onclick="sortOrders('pos')">Pos.</th>
              <th onclick="sortOrders('artikel')">Article</th>
              <th onclick="sortOrders('bezeichnung_artikel')">Type</th>
              <th onclick="sortOrders('menge')">Quantity</th>
              <th onclick="sortOrders('liefermenge')">To be delivered</th>
              <th onclick="sortOrders('versendet')">Sent</th>
              <th onclick="sortOrders('verpackt')">Packed</th>
              <th onclick="sortOrders('in_produktion')">in Production</th>
              <th onclick="sortOrders('offen')">Open</th>
              <th onclick="sortOrders('liefertermin')">Deadline</th>
              <th onclick="sortOrders('verwendung')">Usage</th>
              <th onclick="sortOrders('kommentar')">Comment</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <!-- JS fills up -->
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>

<!-- New order modal -->
<div class="modal fade" id="addOrderModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="addOrderForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create a new order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-3"><label class="form-label">Order</label><input type="text" class="form-control" name="beleg"></div>
        <div class="col-md-2"><label class="form-label">Pos.</label><input type="text" class="form-control" name="pos"></div>
        <div class="col-md-3"><label class="form-label">Article</label><input type="text" class="form-control" name="artikel"></div>
        <div class="col-md-4"><label class="form-label">Type</label><input type="text" class="form-control" name="bezeichnung_artikel"></div>
        <div class="col-md-2"><label class="form-label">Quantity</label><input type="number" class="form-control" name="menge"></div>
        <div class="col-md-2"><label class="form-label">To be delivered</label><input type="number" class="form-control" name="liefermenge"></div>
        <div class="col-md-2"><label class="form-label">Sent</label><input type="number" class="form-control" name="versendet"></div>
        <div class="col-md-2"><label class="form-label">Packed</label><input type="number" class="form-control" name="verpackt"></div>
        <div class="col-md-2"><label class="form-label">in Production</label><input type="text" class="form-control" name="in_produktion"></div>
        <div class="col-md-2"><label class="form-label">Open</label><input type="text" class="form-control" name="offen"></div>
        <div class="col-md-2"><label class="form-label">Deadline</label><input type="date" class="form-control" name="liefertermin"></div>
        <div class="col-md-2"><label class="form-label">Usage</label><input type="text" class="form-control" name="verwendung"></div>
        <div class="col-md-4"><label class="form-label">Comment</label><input type="text" class="form-control" name="kommentar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit modal -->
<div class="modal fade" id="editOrderModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="editOrderForm" class="modal-content">
      <input type="hidden" name="id">
      <div class="modal-header">
        <h5 class="modal-title">Edit order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-3"><label class="form-label">Order</label><input type="text" class="form-control" name="beleg"></div>
        <div class="col-md-2"><label class="form-label">Pos.</label><input type="text" class="form-control" name="pos"></div>
        <div class="col-md-3"><label class="form-label">Article</label><input type="text" class="form-control" name="artikel"></div>
        <div class="col-md-4"><label class="form-label">Type</label><input type="text" class="form-control" name="bezeichnung_artikel"></div>
        <div class="col-md-2"><label class="form-label">Quantity</label><input type="text" class="form-control" name="menge"></div>
        <div class="col-md-2"><label class="form-label">To be delivered</label><input type="text" class="form-control" name="liefermenge"></div>
        <div class="col-md-2"><label class="form-label">Sent</label><input type="text" class="form-control" name="versendet"></div>
        <div class="col-md-2"><label class="form-label">Packed</label><input type="text" class="form-control" name="verpackt"></div>
        <div class="col-md-2"><label class="form-label">in Production</label><input type="text" class="form-control" name="in_produktion"></div>
        <div class="col-md-2"><label class="form-label">Open</label><input type="text" class="form-control" name="offen"></div>
        <div class="col-md-2"><label class="form-label">Deadline</label><input type="date" class="form-control" name="liefertermin"></div>
        <div class="col-md-2"><label class="form-label">Usage</label><input type="text" class="form-control" name="verwendung"></div>
        <div class="col-md-4"><label class="form-label">Comment</label><input type="text" class="form-control" name="kommentar"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const CSRF_TOKEN = <?= json_encode(current_csrf_token()) ?>;
function withCsrf(params = {}) { const data = new URLSearchParams(params); data.append('csrf_token', CSRF_TOKEN); return data; }
function appendCsrf(formData) { formData.append('csrf_token', CSRF_TOKEN); return formData; }
function esc(value) { return String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch])); }
// Sorting direction
let orderBy = '';
let orderDir = 'ASC';

// Loading list
function loadOrders(filters = {}) {
  let params = new URLSearchParams(filters);
  if(orderBy) { params.append('orderBy', orderBy); params.append('orderDir', orderDir);}
  fetch('orders_list.php?' + params.toString())
    .then(res => res.json())
    .then(list => {
      let html = '';
      list.forEach(o => {
        // Coloring logic
        let rowClass = '';
        if (parseInt(o.versendet) === parseInt(o.liefermenge)) rowClass = 'table-status-shipped';
        else if (parseInt(o.versendet) === parseInt(o.verpackt)) rowClass = 'table-status-packed';
        html += `<tr class="${rowClass}">
          <td>${esc(o.beleg)}</td>
          <td>${esc(o.pos)}</td>
          <td>${esc(o.artikel)}</td>
          <td>${esc(o.bezeichnung_artikel)}</td>
          <td>${esc(o.menge)}</td>
          <td>${esc(o.liefermenge)}</td>
          <td>${esc(o.versendet)}</td>
          <td>${esc(o.verpackt)}</td>
          <td>${esc(o.in_produktion)}</td>
          <td>${esc(o.offen)}</td>
          <td>${esc(o.liefertermin)}</td>
          <td>${esc(o.verwendung)}</td>
          <td>${esc(o.kommentar)}</td>
          <td>
            <button class="btn btn-outline-primary btn-sm me-1" onclick="editOrder(${o.id}); event.stopPropagation();">✏️</button>
            <button class="btn btn-outline-danger btn-sm" onclick="deleteOrder(${o.id}); event.stopPropagation();">🗑️</button>
          </td>
        </tr>`;
      });
      document.querySelector('#ordersTable tbody').innerHTML = html;
    });
}
loadOrders();

// Sorting
function sortOrders(field) {
  if (orderBy === field) {
    orderDir = (orderDir === 'ASC' ? 'DESC' : 'ASC');
  } else {
    orderBy = field;
    orderDir = 'ASC';
  }
  loadOrders();
}

// Filter (search form)
document.getElementById('filterForm').onsubmit = function(e) {
  e.preventDefault();
  let data = Object.fromEntries(new FormData(this));
  loadOrders(data);
}

// Save new order
document.getElementById('addOrderForm').onsubmit = function(e) {
  e.preventDefault();
  const data = appendCsrf(new FormData(this));
  fetch('orders_save.php', {method: 'POST', body: data})
    .then(res => res.json()).then(json => {
      if(json.success) {
        document.getElementById('addOrderModal').querySelector('button.btn-close').click();
        this.reset();
        loadOrders();
      } else alert('Hiba: ' + JSON.stringify(json));
    });
}

// Edit: loading data into the modal
function editOrder(id) {
  fetch('orders_details.php?id='+id)
    .then(res => res.json()).then(o => {
      for(const key in o) {
        let el = document.querySelector('#editOrderForm [name="'+key+'"]');
        if(el) el.value = o[key];
      }
      var modal = new bootstrap.Modal(document.getElementById('editOrderModal'));
      modal.show();
    });
}
document.getElementById('editOrderForm').onsubmit = function(e) {
  e.preventDefault();
  const data = appendCsrf(new FormData(this));
  fetch('orders_update.php', {method: 'POST', body: data})
    .then(res => res.json()).then(json => {
      if(json.success) {
        document.getElementById('editOrderModal').querySelector('button.btn-close').click();
        this.reset();
        loadOrders();
      } else alert('Hiba a mentésnél!');
    });
}

// Delete an order
function deleteOrder(id) {
  if (confirm('Are you sure you want to delete this order?')) {
    fetch('orders_delete.php', {method: 'POST', body: withCsrf({id:id})})
      .then(res => res.json()).then(json => {
        if(json.success) loadOrders();
        else alert('Hiba a törlésnél!');
      });
  }
}

function exportTableToCSV(filename = 'export.csv', tableId = 'ordersTable') {
  let table = document.getElementById(tableId);
  let rows = Array.from(table.querySelectorAll('tr'));
  let csv = rows.map(row => {
    return Array.from(row.querySelectorAll('th,td'))
      .map(cell => {
        let text = cell.innerText.replace(/\n/g,' ').replace(/"/g,'""');
        return `"${text}"`;
      }).join(',');
  }).join('\n');
  let blob = new Blob([csv], {type: 'text/csv'});
  let link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = filename;
  link.click();
}



</script>
</body>
</html>
