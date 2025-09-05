@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="text-gradient fw-bold">Menu</h3>
  <a href="{{ route('menus.create') }}" class="btn btn-gradient">Tambah Menu</a>
</div>

<div class="table-responsive">
  <table class="table table-dark align-middle">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th class="text-end">Aksi</th>
      </tr>
    </thead>
    <tbody>
    @foreach($menus as $m)
      <tr>
        <td>{{ $m->name }}</td>
        <td class="text-capitalize">{{ $m->category }}</td>
        <td>Rp {{ number_format($m->price,0,',','.') }}</td>
        <td class="text-end">
          <a href="{{ route('menus.edit',$m) }}" class="btn btn-sm btn-warning btn-glow">Edit</a>
          <form action="{{ route('menus.destroy',$m) }}" method="post" class="d-inline"
                onsubmit="return confirm('Hapus menu?')">@csrf @method('DELETE')
            <button class="btn btn-sm btn-danger btn-glow">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>

<div class="mt-3">
  {{ $menus->links() }}
</div>

<style>
  .text-gradient {
    background: linear-gradient(90deg, #a855f7, #6b21a8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .btn-gradient {
    background: linear-gradient(90deg, #6b21a8, #a855f7);
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 10px;
    transition: all 0.3s ease;
  }
  
  .btn-gradient:hover {
    box-shadow: 0 0 10px rgba(168, 85, 247, 0.7);
    transform: translateY(-2px);
  }

  .btn-glow {
    border-radius: 8px;
    transition: all 0.3s ease;
  }

  .btn-warning.btn-glow:hover {
    box-shadow: 0 0 10px rgba(255, 193, 7, 0.6);
  }
  
  .btn-danger.btn-glow:hover {
    box-shadow: 0 0 10px rgba(239, 68, 68, 0.6);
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
</style>
@endsection
