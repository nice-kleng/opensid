@extends('layouts.app', ['title' => 'Data RT'])

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">Data RT</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center" data-bs-toggle="modal"
                data-bs-target="#modal-create">
                Tambah RT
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
                            <th class="border-0">RW</th>
                            <th class="border-0">No. RT</th>
                            <th class="border-0">Ketua RT</th>
                            <th class="border-0 rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rt as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->rw->dusun->nama_dusun ?? '-' }}</td>
                                <td>{{ $item->rw->no_rw ?? '-' }}</td>
                                <td>{{ $item->no_rt }}</td>
                                <td>{{ $item->ketua_rt ?? '-' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-info"
                                            onclick="editRT({{ $item->id }}, '{{ $item->rw_id }}', '{{ $item->no_rt }}', '{{ $item->ketua_rt }}')">Edit</button>
                                        <form action="{{ route('desa.wilayah.rt.destroy', $item->id) }}" method="POST"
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
                                <td colspan="6" class="text-center">Belum ada data RT.</td>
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
                <form action="{{ route('desa.wilayah.rt.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="h6 modal-title">Tambah RT</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>RW</label>
                            <select name="rw_id" class="form-select" required>
                                @foreach (\Modules\Desa\Models\WilayahRW::with('dusun')->get() as $r)
                                    <option value="{{ $r->id }}">RW {{ $r->no_rw }} -
                                        {{ $r->dusun->nama_dusun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>No. RT</label>
                            <input type="text" class="form-control" name="no_rt" required placeholder="001">
                        </div>
                        <div class="mb-3">
                            <label>Ketua RT</label>
                            <input type="text" class="form-control" name="ketua_rt">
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
                        <h2 class="h6 modal-title">Edit RT</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>RW</label>
                            <select name="rw_id" id="edit_rw_id" class="form-select" required>
                                @foreach (\Modules\Desa\Models\WilayahRW::with('dusun')->get() as $r)
                                    <option value="{{ $r->id }}">RW {{ $r->no_rw }} -
                                        {{ $r->dusun->nama_dusun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>No. RT</label>
                            <input type="text" class="form-control" id="edit_no_rt" name="no_rt" required>
                        </div>
                        <div class="mb-3">
                            <label>Ketua RT</label>
                            <input type="text" class="form-control" id="edit_ketua_rt" name="ketua_rt">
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
        function editRT(id, rw_id, no_rt, ketua_rt) {
            document.getElementById('edit_rw_id').value = rw_id;
            document.getElementById('edit_no_rt').value = no_rt;
            document.getElementById('edit_ketua_rt').value = ketua_rt;

            let url = "{{ route('desa.wilayah.rt.update', ':id') }}";
            url = url.replace(':id', id);
            document.getElementById('form-edit').action = url;

            var myModal = new bootstrap.Modal(document.getElementById('modal-edit'));
            myModal.show();
        }
    </script>
@endpush
