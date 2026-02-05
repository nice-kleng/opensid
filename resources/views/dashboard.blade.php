@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Overview">
        <x-slot name="items">
            <x-breadcrumb-item label="Home" href="#" />
            <x-breadcrumb-item label="Dashboard" href="#" />
            <x-breadcrumb-item label="Overview" active />
        </x-slot>
        <x-slot name="headerActions">
            <x-button label="New Task" icon="fas fa-plus" class="btn-sm" data-bs-toggle="modal"
                data-bs-target="#modal-default" />
        </x-slot>
    </x-breadcrumb>

    {{-- Alert Example --}}
    <x-alert variant="info" class="mb-4">
        Selamat datang di dashboard <strong>{{ config('app.name') }}</strong>. Semua komponen di bawah ini siap digunakan!
    </x-alert>

    <div class="row">
        <div class="col-md-8">
            {{-- Card Example --}}
            <x-card title="Data Analytics" icon="fas fa-chart-line" class="mb-4">
                <x-slot name="headerActions">
                    <x-badge variant="success" pill>Live Update</x-badge>
                    <x-button variant="secondary" data-bs-toggle="modal" data-bs-target="#modalImport" label="Export"
                        icon="fas fa-download" />
                </x-slot>

                <p>Ini adalah contoh penggunaan <strong>x-card</strong>. Anda bisa memasukkan apa saja di sini, termasuk
                    tabel atau form.</p>

                <div class="mt-3">
                    <h6>Contoh Berbagai Form (Universal Handling):</h6>
                    <div class="row">
                        <div class="col-md-6">
                            @php
                                $options = [
                                    'web' => 'Web Development',
                                    'mobile' => 'Mobile App',
                                    'ai' => 'Artificial Intelligence',
                                ];
                                $value = 'sembarang';
                            @endphp
                            <x-input name="username" label="Input with Icon" icon="fas fa-user" placeholder="Username"
                                :value="$value" />
                            <x-input name="password" label="Password with Icon Right" type="password" icon="fas fa-lock"
                                iconRight placeholder="Password" />
                            <x-select name="category" label="Pilih Kategori" :options="$options" />
                        </div>
                        <div class="col-md-6">
                            <x-radio name="gender" label="Jenis Kelamin" :options="['l' => 'Laki-laki', 'p' => 'Perempuan']" inline />
                            <x-checkbox name="remember" label="Ingat Saya" />
                            <x-checkbox name="notifications" label="Aktifkan Notifikasi" isSwitch :checked="false" />
                            <x-file name="attachment" label="Upload Lampiran" help="Format: PDF, JPG, PNG." />
                        </div>
                        <div class="col-12">
                            <x-textarea name="bio" label="Biografi Singkat"
                                placeholder="Ceritakan tentang diri Anda..." />
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <h6>Komponen Tambahan (UI Kit Phase 2):</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label d-block">Dropdowns</label>
                            <x-dropdown label="Options" icon="fas fa-cog" variant="primary">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </x-dropdown>

                            <x-dropdown label="Filter" icon="fas fa-filter" variant="outline-dark" class="ms-2">
                                <li><a class="dropdown-item" href="#">Date</a></li>
                                <li><a class="dropdown-item" href="#">Name</a></li>
                            </x-dropdown>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Spinners</label>
                            <x-spinner variant="primary" />
                            <x-spinner variant="success" type="grow" />
                            <x-spinner variant="danger" size="sm" />
                            <x-button label="Loading..." disabled>
                                <x-slot name="icon">
                                    <x-spinner size="sm" class="me-1" />
                                </x-slot>
                            </x-button>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Accordion</label>
                            <x-accordion id="faqAccordion">
                                <x-accordion-item parent="faqAccordion" title="Apa itu Volt Admin?" open>
                                    Volt Admin adalah template dashboard admin gratis berbasis Bootstrap 5.
                                </x-accordion-item>
                                <x-accordion-item parent="faqAccordion" title="Berapa harganya?">
                                    Gratis dan open source (MIT License).
                                </x-accordion-item>
                            </x-accordion>
                        </div>
                    </div>
                </div>

                <x-slot name="footer">
                    <x-button variant="primary" size="sm" label="Simpan Perubahan" />
                </x-slot>
            </x-card>
        </div>

        <div class="col-md-4">
            <x-card title="Informasi" class="mb-4">
                <p>Gunakan <strong>x-modal</strong> untuk interaksi yang lebih advanced.</p>
                <x-button variant="dark" class="w-100" data-bs-toggle="modal" data-bs-target="#demoModal"
                    label="Buka Modal Demo" />
            </x-card>
        </div>
    </div>

    {{-- Modal Example --}}
    <x-modal id="demoModal" title="Contoh Modal Dinamis">
        <p>Ini adalah isi modal yang dipanggil menggunakan component <code>x-modal</code>.</p>
        <x-input name="email" type="email" label="Alamat Email" placeholder="nama@domain.com" />

        <x-slot name="footer">
            <x-button variant="secondary" data-bs-dismiss="modal" label="Batal" />
            <x-button variant="primary" label="Kirim Data" />
        </x-slot>
    </x-modal>
@endsection
