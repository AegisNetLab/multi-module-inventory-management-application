<?php
require_once 'includes/auth.php';
require_page_login();
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
  <meta charset="UTF-8">
  <title>Materials | Aegisnet application</title>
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
    .table-hover tbody tr:hover { background: #e3ffe3; }
    .btn-success { background-color: #28a745; }
    .modal-header { background: #28a745; color: #fff; }
    .badge-inactive { background: #dc3545; }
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
          <a class="nav-link" href="orders.php">Orders</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="products.php">Products</a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link active" href="materials.php">Materials</a>
        </li>
      </ul>
      <div class="sidebar-footer text-center mt-4">
        <a href="logout.php" class="btn btn-outline-danger w-75">Logout</a>
      </div>
    </nav>
    <!-- Main Content -->
    <main class="col-md-10 ms-sm-auto px-4 py-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Materials</h2>
        <div>
          <button class="btn btn-success me-2" onclick="exportTableToCSV('materials.csv', 'materialsTable')">CSV Export</button>
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMaterialModal">+ New material</button>
        </div>
      </div>
      <!-- Search/filter -->
      <form id="filterForm" class="row g-3 mb-3">
        <div class="col-md-3">
          <input type="text" class="form-control" name="search" placeholder="Search name, article, supplier...">
        </div>
        <div class="col-md-2">
          <select class="form-select" name="is_active">
            <option value="">Active + Inactive</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-outline-success w-100">Filter</button>
        </div>
      </form>
      <div id="filterError" class="text-danger mb-2"></div>
      <div class="table-responsive">
        <table id="materialsTable" class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Article</th>
              <th>Material name</th>
              <th>Description</th>
              <th>Stock</th>
              <th>Warehouse location</th>
              <th>Quantity</th>
              <th>Unit</th>
              <th>QR code</th>
              <th>Product group</th>
              <th>Purchase price (EUR)</th>
              <th>Purchase time (day)</th>
              <th>Supplier</th>
              <th>Status</th>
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

<!-- New material modal -->
<div class="modal fade" id="addMaterialModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="addMaterialForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create new material</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <div class="col-md-3"><label class="form-label">Product code</label><input type="text" class="form-control" name="product_code" required maxlength="10"></div>
        <div class="col-md-3"><label class="form-label">Product name</label><input type="text" class="form-control" name="product_name" required></div>
        <div class="col-md-3"><label class="form-label">Description</label><input type="text" class="form-control" name="description"></div>
        <div class="col-md-3"><label class="form-label">Stock</label><input type="number" step="0.001" class="form-control" name="stock"></div>
        <div class="col-md-3"><label class="form-label">Warehouse location</label><input type="text" class="form-control" name="warehouse_location"></div>
        <div class="col-md-2"><label class="form-label">Quantity</label><input type="text" class="form-control" name="unit"></div>
        <div class="col-md-2"><label class="form-label">Unit</label><input type="text" class="form-control" name="unit_value"></div>
        <div class="col-md-2"><label class="form-label">QR code</label><input type="text" class="form-control" name="qr_unit_pack"></div>
        <div class="col-md-2"><label class="form-label">Product group</label><input type="text" class="form-control" name="product_group"></div>
        <div class="col-md-2"><label class="form-label">Purchase price (EUR)</label><input type="number" step="0.01" class="form-control" name="purchase_price"></div>
        <div class="col-md-2"><label class="form-label">Purchase time (day)</label><input type="number" class="form-control" name="purchase_time"></div>
        <div class="col-md-3"><label class="form-label">Supplier</label><input type="text" class="form-control" name="supplier"></div>
        <div class="col-md-2">
          <label class="form-label">Status</label>
          <select name="is_active" class="form-select">
            <option value="1" selected>Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
</div>
<!-- Edit modal -->
<div class="modal fade" id="editMaterialModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="editMaterialForm" class="modal-content">
      <input type="hidden" name="id">
      <div class="modal-header">
        <h5 class="modal-title">Editing material</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3">
        <!-- Same fields as above -->
        <div class="col-md-3"><label class="form-label">Product code</label><input type="text" class="form-control" name="product_code" required maxlength="10"></div>
        <div class="col-md-3"><label class="form-label">Product name</label><input type="text" class="form-control" name="product_name" required></div>
        <div class="col-md-3"><label class="form-label">Description</label><input type="text" class="form-control" name="description"></div>
        <div class="col-md-3"><label class="form-label">Stock</label><input type="number" step="0.001" class="form-control" name="stock"></div>
        <div class="col-md-3"><label class="form-label">Warehouse location</label><input type="text" class="form-control" name="warehouse_location"></div>
        <div class="col-md-2"><label class="form-label">Quantity</label><input type="text" class="form-control" name="unit"></div>
        <div class="col-md-2"><label class="form-label">Unit</label><input type="text" class="form-control" name="unit_value"></div>
        <div class="col-md-2"><label class="form-label">QR code</label><input type="text" class="form-control" name="qr_unit_pack"></div>
        <div class="col-md-2"><label class="form-label">Product group</label><input type="text" class="form-control" name="product_group"></div>
        <div class="col-md-2"><label class="form-label">Purchase price (EUR)</label><input type="number" step="0.01" class="form-control" name="purchase_price"></div>
        <div class="col-md-2"><label class="form-label">Purchase time (day)</label><input type="number" class="form-control" name="purchase_time"></div>
        <div class="col-md-3"><label class="form-label">Supplier</label><input type="text" class="form-control" name="supplier"></div>
        <div class="col-md-2">
          <label class="form-label">Status</label>
          <select name="is_active" class="form-select">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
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
// CSV export
function exportTableToCSV(filename = 'export.csv', tableId = 'materialsTable') {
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

function loadMaterials(filters = {}) {
  let params = new URLSearchParams(filters);
  fetch('materials_list.php?' + params.toString())
    .then(res => res.json())
    .then(list => {
      let html = '';
      list.forEach(m => {
        html += `<tr${m.is_active == 0 ? ' class="table-danger"' : ''}>
          <td>${esc(m.product_code)}</td>
          <td>${esc(m.product_name)}</td>
          <td>${esc(m.description)}</td>
          <td>${esc(m.stock)}</td>
          <td>${esc(m.warehouse_location)}</td>
          <td>${esc(m.unit)}</td>
          <td>${esc(m.unit_value)}</td>
          <td>${esc(m.qr_unit_pack)}</td>
          <td>${esc(m.product_group)}</td>
          <td>${m.purchase_price ? esc(m.purchase_price)+' EUR' : ''}</td>
          <td>${esc(m.purchase_time)}</td>
          <td>${esc(m.supplier)}</td>
          <td>${m.is_active == 1 ? '<span class="badge bg-success">Aktív</span>' : '<span class="badge badge-inactive">Inaktív</span>'}</td>
          <td>
            <button class="btn btn-outline-primary btn-sm me-1" onclick="editMaterial(${m.id});">✏️</button>
            <button class="btn btn-outline-danger btn-sm" onclick="deleteMaterial(${m.id});">🗑️</button>
          </td>
        </tr>`;
      });
      document.querySelector('#materialsTable tbody').innerHTML = html;
    });
}
loadMaterials();

document.getElementById('filterForm').onsubmit = function(e) {
  e.preventDefault();
  document.getElementById('filterError').textContent = '';
  let data = Object.fromEntries(new FormData(this));
  loadMaterials(data);
}

document.getElementById('addMaterialForm').onsubmit = function(e) {
  e.preventDefault();
  const data = appendCsrf(new FormData(this));
  fetch('materials_save.php', { method: 'POST', body: data })
    .then(res => res.json())
    .then(json => {
      if (json.success) {
        alert('Successful save!');
        document.getElementById('addMaterialModal').querySelector('button.btn-close').click();
        this.reset();
        loadMaterials();
      } else {
        alert('Hiba: ' + (json.message || 'Unknown error'));
      }
    });
};

function editMaterial(id) {
  fetch('materials_details.php?id='+id)
    .then(res => res.json())
    .then(m => {
      for(const key in m) {
        let el = document.querySelector('#editMaterialForm [name="'+key+'"]');
        if(el) el.value = m[key];
      }
      var modal = new bootstrap.Modal(document.getElementById('editMaterialModal'));
      modal.show();
    });
}
document.getElementById('editMaterialForm').onsubmit = function(e) {
  e.preventDefault();
  const data = appendCsrf(new FormData(this));
  fetch('materials_update.php', {method: 'POST', body: data})
    .then(res => res.json())
    .then(json => {
      if(json.success) {
        document.getElementById('editMaterialModal').querySelector('button.btn-close').click();
        this.reset();
        loadMaterials();
      } else alert('Error while saving!');
    });
}
function deleteMaterial(id) {
  if (confirm('Are you sure you want to delete this material?')) {
    fetch('materials_delete.php', {method: 'POST', body: withCsrf({id:id})})
      .then(res => res.json()).then(json => {
        if(json.success) loadMaterials();
        else alert('Error while deleting!');
      });
  }
}
</script>
</body>
</html>
