@extends('layouts.app', ['title' => 'Data RW'])

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item"><a href="#">Pemerintahan</a></li>
                    <li class="breadcrumb-item"><a href="#">Wilayah</a></li>
                    <li class="breadcrumb-item active" aria-current="page">RW</li>
                </ol>
            </nav>
            <h2 class="h4">Data RW</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center" data-bs-toggle="modal"
                data-bs-target="#modal-create">
                Tambah RW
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
                            <th class="border-0">Dusun</th>
                            <th class="border-0">No. RW</th>
                            <th class="border-0">Ketua RW</th>
                            <th class="border-0 rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rw as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->dusun->nama_dusun ?? '-' }}</td>
                                <td>{{ $item->no_rw }}</td>
                                <td>{{ $item->ketua_rw ?? '-' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-info"
                                            onclick="editRW({{ $item->id }}, '{{ $item->dusun_id }}', '{{ $item->no_rw }}', '{{ $item->ketua_rw }}')">Edit</button>
                                        <form action="{{ route('desa.wilayah.rw.destroy', $item->id) }}" method="POST"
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
                                <td colspan="5" class="text-center">Belum ada data RW.</td>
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
                <form action="{{ route('desa.wilayah.rw.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="h6 modal-title">Tambah RW</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Dusun</label>
                            <select name="dusun_id" class="form-select" required>
                                @foreach (\Modules\Desa\Models\WilayahDusun::all() as $d)
                                    <option value="{{ $d->id }}">{{ $d->nama_dusun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>No. RW</label>
                            <input type="text" class="form-control" name="no_rw" required placeholder="01">
                        </div>
                        <div class="mb-3">
                            <label>Ketua RW</label>
                            <input type="text" class="form-control" name="ketua_rw">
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
                        <h2 class="h6 modal-title">Edit RW</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Dusun</label>
                            <select name="dusun_id" id="edit_dusun_id" class="form-select" required>
                                @foreach (\Modules\Desa\Models\WilayahDusun::all() as $d)
                                    <option value="{{ $d->id }}">{{ $d->nama_dusun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>No. RW</label>
                            <input type="text" class="form-control" id="edit_no_rw" name="no_rw" required>
                        </div>
                        <div class="mb-3">
                            <label>Ketua RW</label>
                            <input type="text" class="form-control" id="edit_ketua_rw" name="ketua_rw">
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
        function editRW(id, dusun_id, no_rw, ketua_rw) {
            document.getElementById('edit_dusun_id').value = dusun_id;
            document.getElementById('edit_no_rw').value = no_rw;
            document.getElementById('edit_ketua_rw').value = ketua_rw;

            let url = "{{ route('desa.wilayah.rw.update', ':id') }}";
            url = url.replace(':id', id);
            document.getElementById('form-edit').action = url;

            var myModal = new bootstrap.Modal(document.getElementById('modal-edit'));
            myModal.show();
        }
    </script>
@endpush
