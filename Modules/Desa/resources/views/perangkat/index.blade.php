@extends('layouts.app', ['title' => 'Data Perangkat Desa'])

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">Perangkat Desa</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center" data-bs-toggle="modal"
                data-bs-target="#modal-create">
                Tambah Perangkat
            </button>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-centered table-nowrap mb-0 rounded">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 rounded-start">No</th>
                            <th class="border-0">Nama & Gelar</th>
                            <th class="border-0">Jabatan</th>
                            <th class="border-0">NIAP/NIP</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perangkat as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_gelar }}</td>
                                <td>{{ $item->jabatan }}</td>
                                <td>{{ $item->niap ?? '-' }}</td>
                                <td><span class="badge bg-success">{{ ucfirst($item->status_jabatan) }}</span></td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-info"
                                            onclick="editPerangkat({{ $item->id }}, '{{ $item->nama_gelar }}', '{{ $item->jabatan }}', '{{ $item->niap }}', '{{ $item->status_jabatan }}')">Edit</button>
                                        <form action="{{ route('desa.perangkat.destroy', $item->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data perangkat desa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Create -->
    <div class="modal fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="{{ route('desa.perangkat.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="h6 modal-title">Tambah Perangkat</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Lengkap & Gelar</label>
                            <input type="text" class="form-control" name="nama_gelar" required>
                        </div>
                        <div class="mb-3">
                            <label>Jabatan</label>
                            <input type="text" class="form-control" name="jabatan" required
                                placeholder="Contoh: Kepala Desa">
                        </div>
                        <div class="mb-3">
                            <label>NIAP / NIP</label>
                            <input type="text" class="form-control" name="niap">
                        </div>
                        <div class="mb-3">
                            <label>Status Jabatan</label>
                            <select name="status_jabatan" class="form-select">
                                <option value="definitif">Definitif</option>
                                <option value="plt">Pelaksana Tugas (Plt)</option>
                                <option value="plh">Pelaksana Harian (Plh)</option>
                                <option value="penjabat">Penjabat (Pj)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary">Simpan</button>
                        <button type="button" class="btn btn-link text-gray-600 ms-auto"
                            data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modal-edit" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-edit" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h2 class="h6 modal-title">Edit Perangkat</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Lengkap & Gelar</label>
                            <input type="text" class="form-control" id="edit_nama_gelar" name="nama_gelar" required>
                        </div>
                        <div class="mb-3">
                            <label>Jabatan</label>
                            <input type="text" class="form-control" id="edit_jabatan" name="jabatan" required>
                        </div>
                        <div class="mb-3">
                            <label>NIAP / NIP</label>
                            <input type="text" class="form-control" id="edit_niap" name="niap">
                        </div>
                        <div class="mb-3">
                            <label>Status Jabatan</label>
                            <select name="status_jabatan" id="edit_status_jabatan" class="form-select">
                                <option value="definitif">Definitif</option>
                                <option value="plt">Pelaksana Tugas (Plt)</option>
                                <option value="plh">Pelaksana Harian (Plh)</option>
                                <option value="penjabat">Penjabat (Pj)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary">Update</button>
                        <button type="button" class="btn btn-link text-gray-600 ms-auto"
                            data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function editPerangkat(id, nama, jabatan, niap, status) {
            document.getElementById('edit_nama_gelar').value = nama;
            document.getElementById('edit_jabatan').value = jabatan;
            document.getElementById('edit_niap').value = niap;
            document.getElementById('edit_status_jabatan').value = status;

            let url = "{{ route('desa.perangkat.update', ':id') }}";
            url = url.replace(':id', id);
            document.getElementById('form-edit').action = url;

            var myModal = new bootstrap.Modal(document.getElementById('modal-edit'));
            myModal.show();
        }
    </script>
@endpush
