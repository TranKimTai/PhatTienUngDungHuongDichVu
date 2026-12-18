<?php
$pageTitle = 'Quản lý Tài liệu (RESTful API)';
require_once __DIR__ . '/app/core/bootstrap.php';
render_header();
?>
<section class="panel">
  <div class="section-heading">
    <div>
      <span class="badge">RESTFUL API · PHP & MYSQL</span>
      <h2 style="margin-top:10px">Quản lý Tài liệu (Bảng Tai_lieu)</h2>
      <p class="subtle">Giao diện gọi trực tiếp API <code>api/tailieu.php</code> (GET, POST, PUT, DELETE).</p>
    </div>
  </div>

  <!-- Tìm kiếm theo tên & Tìm hết -->
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px">
    <input id="searchTen" type="text" placeholder="Nhập tên tài liệu cần tìm..." style="flex:1;min-width:200px;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px">
    <button type="button" class="btn primary" onclick="timKiem()">Tìm kiếm</button>
    <button type="button" class="btn ghost" onclick="timHet()">Tìm hết</button>
  </div>

  <!-- Form nhập thông tin: Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia -->
  <div class="form" style="margin-bottom:20px;padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px">
    <div class="form-row">
      <div>
        <label for="Ma_TL">Ma_TL *</label>
        <input id="Ma_TL" type="text" maxlength="20" placeholder="Ví dụ: TL04">
      </div>
      <div>
        <label for="Ten_TL">Ten_TL *</label>
        <input id="Ten_TL" type="text" maxlength="255" placeholder="Nhập tên tài liệu">
      </div>
    </div>
    <div class="form-row">
      <div>
        <label for="Ngay_XB">Ngay_XB *</label>
        <input id="Ngay_XB" type="date">
      </div>
      <div>
        <label for="Tac_Gia">Tac_Gia *</label>
        <input id="Tac_Gia" type="text" maxlength="150" placeholder="Nhập tên tác giả">
      </div>
    </div>
    <div>
      <label for="Gia">Gia (VNĐ) *</label>
      <input id="Gia" type="number" min="0" placeholder="Ví dụ: 150000">
    </div>
    <div id="apiNotice" style="display:none;margin-top:10px" class="notice"></div>
  </div>

  <!-- Bảng dữ liệu có nút Xóa -->
  <div class="table-scroller">
    <table class="data-table">
      <thead>
        <tr>
          <th>Ma_TL</th>
          <th>Ten_TL</th>
          <th>Ngay_XB</th>
          <th>Tac_Gia</th>
          <th>Gia</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody id="tailieuBody">
        <tr><td colspan="6">Đang tải dữ liệu...</td></tr>
      </tbody>
    </table>
  </div>

  <!-- Nút Thêm nằm dưới cùng -->
  <div class="form-actions" style="margin-top:18px;justify-content:flex-end">
    <button type="button" id="btnHuySua" class="btn ghost" style="display:none" onclick="resetForm()">Hủy sửa</button>
    <button type="button" id="btnSua" class="btn ghost" onclick="suaTaiLieu()">Lưu Sửa</button>
    <button type="button" id="btnThem" class="btn primary" onclick="themTaiLieu()">Thêm</button>
  </div>
</section>

<script>
const API_URL = <?= json_encode(site_url('api/tailieu.php')) ?>;
let dangSua = false;

function showNotice(msg, isError = false) {
  const el = document.getElementById('apiNotice');
  el.textContent = msg;
  el.className = 'notice ' + (isError ? 'error' : 'success');
  el.style.display = 'block';
}

function escapeHtml(str) {
  return String(str ?? '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
}

function renderTable(list) {
  const tbody = document.getElementById('tailieuBody');
  if (!Array.isArray(list) || list.length === 0) {
    tbody.innerHTML = '<tr><td colspan="6">Chưa có tài liệu nào.</td></tr>';
    return;
  }
  tbody.innerHTML = list.map(item => `
    <tr>
      <td><strong>${escapeHtml(item.Ma_TL)}</strong></td>
      <td>${escapeHtml(item.Ten_TL)}</td>
      <td>${escapeHtml(item.Ngay_XB)}</td>
      <td>${escapeHtml(item.Tac_Gia)}</td>
      <td>${Number(item.Gia).toLocaleString('vi-VN')}đ</td>
      <td>
        <button type="button" class="btn small ghost" onclick='chonSua(${JSON.stringify(item)})'>Sửa</button>
        <button type="button" class="btn small danger" onclick="xoaTaiLieu('${escapeHtml(item.Ma_TL)}')">Xóa</button>
      </td>
    </tr>
  `).join('');
}

async function timHet() {
  document.getElementById('searchTen').value = '';
  try {
    const res = await fetch(API_URL);
    const data = await res.json();
    renderTable(data);
  } catch (err) {
    showNotice('Lỗi kết nối API: ' + err.message, true);
  }
}

async function timKiem() {
  const kw = document.getElementById('searchTen').value.trim();
  try {
    const res = await fetch(`${API_URL}?ten=${encodeURIComponent(kw)}`);
    const data = await res.json();
    renderTable(data);
  } catch (err) {
    showNotice('Lỗi kết nối API: ' + err.message, true);
  }
}

function getFormPayload() {
  return {
    Ma_TL: document.getElementById('Ma_TL').value.trim(),
    Ten_TL: document.getElementById('Ten_TL').value.trim(),
    Ngay_XB: document.getElementById('Ngay_XB').value,
    Tac_Gia: document.getElementById('Tac_Gia').value.trim(),
    Gia: Number(document.getElementById('Gia').value)
  };
}

function resetForm() {
  document.getElementById('Ma_TL').value = '';
  document.getElementById('Ma_TL').readOnly = false;
  document.getElementById('Ten_TL').value = '';
  document.getElementById('Ngay_XB').value = '';
  document.getElementById('Tac_Gia').value = '';
  document.getElementById('Gia').value = '';
  dangSua = false;
  document.getElementById('btnHuySua').style.display = 'none';
}

function chonSua(item) {
  document.getElementById('Ma_TL').value = item.Ma_TL;
  document.getElementById('Ma_TL').readOnly = true;
  document.getElementById('Ten_TL').value = item.Ten_TL;
  document.getElementById('Ngay_XB').value = item.Ngay_XB;
  document.getElementById('Tac_Gia').value = item.Tac_Gia;
  document.getElementById('Gia').value = item.Gia;
  dangSua = true;
  document.getElementById('btnHuySua').style.display = 'inline-flex';
  showNotice('Đang chỉnh sửa tài liệu ' + item.Ma_TL + '. Sau khi sửa hãy bấm "Lưu Sửa".');
}

async function themTaiLieu() {
  const payload = getFormPayload();
  const res = await fetch(API_URL, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
  const data = await res.json();
  showNotice(data.message || (res.ok ? 'Thêm thành công' : 'Thêm thất bại'), !res.ok);
  if (res.ok) {
    resetForm();
    timHet();
  }
}

async function suaTaiLieu() {
  const payload = getFormPayload();
  if (!payload.Ma_TL) {
    showNotice('Vui lòng chọn một tài liệu từ bảng để sửa.', true);
    return;
  }
  const res = await fetch(`${API_URL}?ma_tl=${encodeURIComponent(payload.Ma_TL)}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
  const data = await res.json();
  showNotice(data.message || (res.ok ? 'Cập nhật thành công' : 'Cập nhật thất bại'), !res.ok);
  if (res.ok) {
    resetForm();
    timHet();
  }
}

async function xoaTaiLieu(ma_tl) {
  if (!confirm('Bạn có chắc muốn xóa tài liệu ' + ma_tl + '?')) return;
  const res = await fetch(`${API_URL}?ma_tl=${encodeURIComponent(ma_tl)}`, {
    method: 'DELETE'
  });
  const data = await res.json();
  showNotice(data.message || (res.ok ? 'Xóa thành công' : 'Xóa thất bại'), !res.ok);
  if (res.ok) {
    if (document.getElementById('Ma_TL').value === ma_tl) resetForm();
    timHet();
  }
}

timHet();
</script>
<?php render_footer(); ?>
