@extends('layouts.app', ['title' => 'Data Dusun'])

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="#">Pemerintahan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Wilayah Dusun</li>
                </ol>
            </nav>
            <h2 class="h4">Data Dusun</h2>
            <p class="mb-0">Kelola data pembagian wilayah dusun.</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center" data-bs-toggle="modal"
                data-bs-target="#modal-create">
                <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                Tambah Dusun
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
                            <th class="border-0">Nama Dusun</th>
                            <th class="border-0">Kepala Dusun</th>
                            <th class="border-0 rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dusun as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_dusun }}</td>
                                <td>{{ $item->kepala_dusun ?? '-' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-info"
                                            onclick="editDusun({{ $item->id }}, '{{ $item->nama_dusun }}', '{{ $item->kepala_dusun }}')">Edit</button>
                                        <form action="{{ route('desa.wilayah.dusun.destroy', $item->id) }}" method="POST"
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
                                <td colspan="4" class="text-center">Belum ada data dusun.</td>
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
                <form action="{{ route('desa.wilayah.dusun.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="h6 modal-title">Tambah Dusun Baru</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_dusun">Nama Dusun</label>
                            <input type="text" class="form-control" id="nama_dusun" name="nama_dusun" required>
                        </div>
                        <div class="mb-3">
                            <label for="kepala_dusun">Kepala Dusun (Optional)</label>
                            <input type="text" class="form-control" id="kepala_dusun" name="kepala_dusun">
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
                        <h2 class="h6 modal-title">Edit Dusun</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_dusun">Nama Dusun</label>
                            <input type="text" class="form-control" id="edit_nama_dusun" name="nama_dusun" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_kepala_dusun">Kepala Dusun (Optional)</label>
                            <input type="text" class="form-control" id="edit_kepala_dusun" name="kepala_dusun">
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
        function editDusun(id, nama, kepala) {
            // Set values
            document.getElementById('edit_nama_dusun').value = nama;
            document.getElementById('edit_kepala_dusun').value = kepala;

            // Set action url
            let url = "{{ route('desa.wilayah.dusun.update', ':id') }}";
            url = url.replace(':id', id);
            document.getElementById('form-edit').action = url;

            // Show modal
            var myModal = new bootstrap.Modal(document.getElementById('modal-edit'));
            myModal.show();
        }
    </script>
@endpush
