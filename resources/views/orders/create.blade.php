@extends('layouts.app')

@section('content')
<h3 class="mb-4 text-gradient fw-bold">Buat Pesanan</h3>

<form method="post" action="{{ route('orders.store') }}" id="order-form">
  @csrf

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label fw-semibold">Nama Pelanggan</label>
      <input name="customer_name" class="form-control classy-input" required>
    </div>
    <div class="col-md-3">
      <label class="form-label fw-semibold">Nomor Meja</label>
      <input name="table_number" type="number" min="1" class="form-control classy-input" required>
    </div>
  </div>

  <hr class="text-light">

  <div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="text-light">Item Pesanan</h5>
    <button type="button" class="btn btn-sm btn-gradient" id="add-row">Tambah Item</button>
  </div>

  <div class="table-responsive">
    <table class="table table-dark align-middle" id="items-table">
      <thead>
        <tr>
          <th style="width:45%">Menu</th>
          <th style="width:15%">Harga</th>
          <th style="width:15%">Qty</th>
          <th style="width:15%">Subtotal</th>
          <th style="width:10%"></th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th id="grand-total">Rp 0</th>
          <th></th>
        </tr>
      </tfoot>
    </table>
  </div>

  <button class="btn btn-success-glow mt-3">Simpan Pesanan</button>
</form>

@php
$menusJson = $menus->map(fn($m)=>[
  'id'=>$m->id,'name'=>$m->name,'price'=>$m->price,
  'text'=>$m->name.' ('.ucfirst($m->category).')'
])->values();
@endphp
@endsection

@push('scripts')
<script>
const MENUS = @json($menusJson);
const tbody = document.querySelector('#items-table tbody');
const fmt = n => new Intl.NumberFormat('id-ID').format(n);

function menuSelectHTML(idx){
  let opt = MENUS.map(m => `<option value="${m.id}" data-price="${m.price}">${m.text}</option>`).join('');
  return `<select name="items[${idx}][menu_id]" class="form-select classy-input menu-select" required>${opt}</select>`;
}
function rowHTML(idx){
  return `<tr>
    <td>${menuSelectHTML(idx)}</td>
    <td class="price">Rp 0</td>
    <td><input name="items[${idx}][quantity]" type="number" min="1" value="1" class="form-control classy-input qty"></td>
    <td class="subtotal">Rp 0</td>
    <td><button type="button" class="btn btn-sm btn-outline-danger del">🗑 Hapus</button></td>
  </tr>`;
}
function recalc(){
  let total = 0;
  tbody.querySelectorAll('tr').forEach(tr=>{
    const select = tr.querySelector('.menu-select');
    const price  = Number(select.selectedOptions[0].dataset.price || 0);
    tr.querySelector('.price').innerText = 'Rp ' + fmt(price);
    const qty    = Number(tr.querySelector('.qty').value || 0);
    const sub    = price * qty;
    tr.querySelector('.subtotal').innerText = 'Rp ' + fmt(sub);
    total += sub;
  });
  document.querySelector('#grand-total').innerText = 'Rp ' + fmt(total);
}
function bind(tr){
  tr.querySelector('.menu-select').addEventListener('change', recalc);
  tr.querySelector('.qty').addEventListener('input', recalc);
  tr.querySelector('.del').addEventListener('click', ()=>{ tr.remove(); recalc(); });
  recalc();
}
document.getElementById('add-row').addEventListener('click', ()=>{
  const idx = tbody.querySelectorAll('tr').length;
  tbody.insertAdjacentHTML('beforeend', rowHTML(idx));
  bind(tbody.lastElementChild);
});
// buat 1 baris awal
document.getElementById('add-row').click();
</script>
@endpush

<style>
  .text-gradient {
    background: linear-gradient(90deg, #a855f7, #6b21a8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* Input & textarea dark mode */
.form-control, 
.form-select, 
textarea, 
input {
  background-color: rgba(15, 15, 25, 0.95) !important;
  color: #f5f5f5 !important;
  border: 1px solid rgba(120, 120, 150, 0.5) !important;
}

.form-control:focus,
.form-select:focus {
  background-color: rgba(25, 25, 40, 0.95) !important;
  border-color: #a855f7 !important;
  box-shadow: 0 0 6px rgba(168, 85, 247, 0.5) !important;
  color: #fff !important;
}


  .classy-input {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.15);
    color: #f1f1f1;
    border-radius: 8px;
    transition: all 0.3s ease;
  }

  .classy-input:focus {
    background: rgba(255,255,255,0.1);
    border-color: #a855f7;
    box-shadow: 0 0 8px rgba(168, 85, 247, 0.6);
    color: #fff;
  }

  .table {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
  }

  .table tbody tr:hover {
        transform: translateY();
  }

  .btn-gradient {
    background: linear-gradient(90deg, #6b21a8, #a855f7);
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 8px;
    transition: all 0.3s ease;
  }

  .btn-gradient:hover {
    box-shadow: 0 0 10px rgba(168, 85, 247, 0.7);
    transform: translateY(-2px);
  }

  .btn-success-glow {
    background: linear-gradient(90deg, #16a34a, #22c55e);
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 12px;
    transition: all 0.3s ease;
  }

  .btn-success-glow:hover {
    box-shadow: 0 0 12px rgba(34,197,94,0.7);
    transform: translateY(-2px);
  }
</style>
