@extends('layouts.app', ['title' => 'Data Lembaga Desa'])

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">Lembaga Desa</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center" data-bs-toggle="modal"
                data-bs-target="#modal-create">
                Tambah Lembaga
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
                            <th class="border-0">Nama Lembaga</th>
                            <th class="border-0">Ketua</th>
                            <th class="border-0">Deskripsi</th>
                            <th class="border-0 rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lembaga as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_lembaga }}</td>
                                <td>{{ $item->ketua ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 50) }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-info"
                                            onclick="editLembaga({{ $item->id }}, '{{ $item->nama_lembaga }}', '{{ $item->ketua }}')">Edit</button>
                                        <form action="{{ route('desa.lembaga.destroy', $item->id) }}" method="POST"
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
                                <td colspan="5" class="text-center">Belum ada data lembaga desa.</td>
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
                <form action="{{ route('desa.lembaga.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="h6 modal-title">Tambah Lembaga</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Lembaga</label>
                            <input type="text" class="form-control" name="nama_lembaga" required
                                placeholder="Contoh: BPD, LPM, Karang Taruna">
                        </div>
                        <div class="mb-3">
                            <label>Ketua</label>
                            <input type="text" class="form-control" name="ketua">
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="3"></textarea>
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
                        <h2 class="h6 modal-title">Edit Lembaga</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Lembaga</label>
                            <input type="text" class="form-control" id="edit_nama_lembaga" name="nama_lembaga" required>
                        </div>
                        <div class="mb-3">
                            <label>Ketua</label>
                            <input type="text" class="form-control" id="edit_ketua" name="ketua">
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
        function editLembaga(id, nama, ketua) {
            document.getElementById('edit_nama_lembaga').value = nama;
            document.getElementById('edit_ketua').value = ketua;

            let url = "{{ route('desa.lembaga.update', ':id') }}";
            url = url.replace(':id', id);
            document.getElementById('form-edit').action = url;

            var myModal = new bootstrap.Modal(document.getElementById('modal-edit'));
            myModal.show();
        }
    </script>
@endpush
