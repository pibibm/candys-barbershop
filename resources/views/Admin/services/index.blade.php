@extends('layouts.admin')
@section('title', 'Manajemen Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <small class="text-uppercase text-muted fw-bold">Katalog Paket &amp; Harga • Canggu Station</small>
        <h3 class="fw-bold mb-0">Layanan Barbershop</h3>
    </div>
    <button type="button" class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#addServiceModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="stat-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if($services->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada layanan tersedia.</td>
                    </tr>
                @else
                    @foreach($services as $service)
                        <tr>
                            <td class="fw-bold">{{ $service->name }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $service->category }}</span>
                            </td>
                            <td class="fw-semibold text-success">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editServiceModal{{ $service->id }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline ms-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus layanan {{ $service->name }}?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Layanan -->
                        <div class="modal fade" id="editServiceModal{{ $service->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.services.update', $service->id) }}" method="POST" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Edit Layanan: {{ $service->name }}</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Nama Layanan</label>
                                            <input type="text" name="name" value="{{ $service->name }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Kategori</label>
                                            <input type="text" name="category" value="{{ $service->category }}" class="form-control" placeholder="Contoh: Haircut, Treatment, Package" required>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label small fw-semibold">Harga (Rp)</label>
                                            <input type="number" name="price" value="{{ $service->price }}" class="form-control" min="0" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-navy btn-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Layanan -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.services.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Layanan Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Layanan</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Signature Haircut" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <input type="text" name="category" class="form-control" placeholder="Contoh: Haircut, Treatment, Package" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" placeholder="75000" min="0" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-navy btn-sm">Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>
@endsection