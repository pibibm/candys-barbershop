@extends('layouts.admin')
@section('title', 'Manajemen Barber & Stylist')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <small class="text-uppercase text-muted fw-bold">Tim Stylist • Canggu Station</small>
        <h3 class="fw-bold mb-0">Barber &amp; Stylist</h3>
    </div>
    <button type="button" class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#addBarberModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barber
    </button>
</div>

<div class="stat-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Nama Barber</th>
                    <th>Spesialisasi</th>
                    <th>Bio / Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if($barbers->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data barber terdaftar.</td>
                    </tr>
                @else
                    @foreach($barbers as $barber)
                        <tr>
                            <td>
                                @if(!empty($barber->photo))
                                    <img src="{{ asset('storage/' . $barber->photo) }}" alt="{{ $barber->name }}" class="barber-avatar">
                                @else
                                    <div class="barber-avatar-placeholder">
                                        {{ strtoupper(substr($barber->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $barber->name }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $barber->specialty ?? 'Senior Barber' }}</span>
                            </td>
                            <td class="text-muted">{{ $barber->bio ?? '-' }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editBarberModal{{ $barber->id }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <form action="{{ route('admin.barbers.destroy', $barber->id) }}" method="POST" class="d-inline ms-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus barber {{ $barber->name }}?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Barber -->
                        <div class="modal fade" id="editBarberModal{{ $barber->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.barbers.update', $barber->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Edit Barber: {{ $barber->name }}</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Nama Barber</label>
                                            <input type="text" name="name" value="{{ $barber->name }}" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Spesialisasi</label>
                                            <input type="text" name="specialty" value="{{ $barber->specialty ?? '' }}" class="form-control" placeholder="Contoh: Fade & Taper, Beard Styling">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Bio Singkat</label>
                                            <textarea name="bio" rows="3" class="form-control">{{ $barber->bio ?? '' }}</textarea>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label small fw-semibold">Ganti Foto (Opsional)</label>
                                            <input type="file" name="photo" class="form-control" accept="image/*">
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

<!-- Modal Tambah Barber -->
<div class="modal fade" id="addBarberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.barbers.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Barber Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Barber</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Spesialisasi</label>
                    <input type="text" name="specialty" class="form-control" placeholder="Contoh: Classic Cut & Hot Towel Shave">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bio Singkat</label>
                    <textarea name="bio" rows="3" class="form-control" placeholder="Pengalaman atau gaya potongan andalan..."></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Foto Barber (Opsional)</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-navy btn-sm">Simpan Barber</button>
            </div>
        </form>
    </div>
</div>
@endsection