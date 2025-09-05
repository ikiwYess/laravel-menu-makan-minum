@extends('layouts.app')

@section('content')
<h3 class="mb-4 text-gradient fw-bold">Edit Menu</h3>

<form method="post" action="{{ route('menus.update',$menu) }}" class="row g-3">
  @csrf 
  @method('PUT')

  <div class="col-md-6">
    <label class="form-label fw-semibold">Nama</label>
    <input name="name" class="form-control classy-input" value="{{ old('name',$menu->name) }}" required>
  </div>

  <div class="col-md-3">
    <label class="form-label fw-semibold">Kategori</label>
    <select name="category" class="form-select classy-input">
      @foreach(['makanan','minuman'] as $c)
        <option value="{{ $c }}" @selected(old('category',$menu->category)==$c) class="text-capitalize">{{ $c }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label fw-semibold">Harga</label>
    <input name="price" type="number" step="0.01" class="form-control classy-input" value="{{ old('price',$menu->price) }}" required>
  </div>

  <div class="col-12">
    <label class="form-label fw-semibold">Deskripsi</label>
    <textarea name="description" class="form-control classy-input" rows="3">{{ old('description',$menu->description) }}</textarea>
  </div>

  <div class="col-12 d-flex gap-2">
    <button class="btn btn-gradient">🔄 Update</button>
    <a href="{{ route('menus.index') }}" class="btn btn-outline-light">⬅ Kembali</a>
  </div>
</form>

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

  .btn-gradient {
    background: linear-gradient(90deg, #6b21a8, #a855f7);
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 12px;
    transition: all 0.3s ease;
  }

  .btn-gradient:hover {
    box-shadow: 0 0 12px rgba(168, 85, 247, 0.7);
    transform: translateY(-2px);
  }

  .btn-outline-light {
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
    color: #f1f1f1;
  }

  .btn-outline-light:hover {
    background: rgba(255,255,255,0.1);
    border-color: #a855f7;
    color: #d8b4fe;
  }
</style>
@endsection
