@extends('layouts.app')
@section('content')
<div class="order-detail-container p-4">

  <h3 class="fw-bold text-gradient mb-3">📑 Detail Pesanan #{{ $order->id }}</h3>

  <div class="mb-3">
    <p class="mb-1"><strong>Pelanggan:</strong> {{ $order->customer_name }}</p>
    <p class="mb-1"><strong>Meja:</strong> {{ $order->table_number }}</p>
    <p class="mb-1"><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
  </div>

  <div class="table-responsive">
    <table class="table table-dark align-middle">
      <thead>
        <tr>
          <th>Menu</th>
          <th>Harga</th>
          <th>Qty</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
      @foreach($order->items as $it)
        <tr>
          <td>{{ $it->menu->name }}</td>
          <td>Rp {{ number_format($it->menu->price,0,',','.') }}</td>
          <td>{{ $it->quantity }}</td>
          <td>Rp {{ number_format($it->subtotal,0,',','.') }}</td>
        </tr>
      @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th class="fw-bold text-gradient">Rp {{ number_format($order->total_price,0,',','.') }}</th>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="mt-4">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-light">⬅ Kembali</a>
    <a href="{{ route('orders.print', $order) }}" class="btn btn-gradient" target="_blank">🖨 Cetak Struk</a>
  </div>

</div>
@endsection

<style>
  .order-detail-container {
    background: rgba(20,20,30,0.95);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.6);
    color: #e5e5e5;
    max-width: 800px;
    margin: auto;
  }

  .text-gradient {
    background: linear-gradient(90deg, #a855f7, #6b21a8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .table {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
  }
  
  .table tbody tr {
      transition: all 0.5s ease;
  }

    .table tbody tr:hover {
        transform: translateY(-2px);
  }

  .btn-gradient {
    background: linear-gradient(90deg, #6b21a8, #a855f7);
    border: none;
    color: #fff !important;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 10px;
    transition: all 0.3s ease;
  }

  .btn-gradient:hover {
    box-shadow: 0 0 10px rgba(168, 85, 247, 0.7);
    transform: translateY(-2px);
  }
</style>
