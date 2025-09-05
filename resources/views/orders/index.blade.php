@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="fw-bold text-gradient">Daftar Pesanan</h3>
  <a href="{{ route('orders.create') }}" class="btn btn-gradient">Pesanan Baru</a>
</div>

<div class="table-responsive">
  <table class="table table-dark align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Pelanggan</th>
        <th>Meja</th>
        <th>Item</th>
        <th>Total</th>
        <th>Tanggal</th>
        <th class="text-end">Aksi</th>
      </tr>
    </thead>
    <tbody>
    @foreach($orders as $o)
      <tr>
        <td>{{ $o->id }}</td>
        <td>{{ $o->customer_name }}</td>
        <td>{{ $o->table_number }}</td>
        <td>{{ $o->items_count }}</td>
        <td>Rp {{ number_format($o->total_price,0,',','.') }}</td>
        <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
        <td class="text-end">
          <a href="{{ route('orders.show',$o) }}" class="btn btn-sm btn-outline-info">Detail</a>
          <form action="{{ route('orders.destroy',$o) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus pesanan?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>

<div class="mt-3">
  {{ $orders->links() }}
</div>
@endsection

<style>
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

  .btn-outline-info {
    border: 1px solid #38bdf8;
    color: #38bdf8;
  }
  .btn-outline-info:hover {
    background: #38bdf8;
    color: #fff;
  }

  .btn-outline-danger {
    border: 1px solid #ef4444;
    color: #ef4444;
  }
  .btn-outline-danger:hover {
    background: #ef4444;
    color: #fff;
  }
</style>
