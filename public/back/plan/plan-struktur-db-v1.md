# ERD Sistem Informasi Desa Multi‑Tenant (Komersial)

Dokumen ini adalah **fondasi desain database** untuk produk *Platform Sistem Informasi Desa Terintegrasi* berbasis **Laravel multi‑tenant (single database)**.

Fokus desain:

* Desa maju
* SaaS komersial penuh
* Modular & scalable
* Aman untuk data sensitif

---

## 1. Konsep Multi‑Tenant (Dasar ERD)

Semua data **WAJIB terikat ke desa** menggunakan `desa_id`.

```
DESA (tenant)
 ├── penduduk
 ├── keluarga
 ├── users
 ├── surat
 ├── bansos
 ├── pengaduan
 └── dst...
```

`desa_id` = kunci utama isolasi data antar desa.

---

## 2. Tabel Inti (CORE TABLES)

### 2.1 desas

```sql
desas
- id (PK)
- kode_desa (unique)
- nama_desa
- alamat
- kecamatan
- kabupaten
- provinsi
- paket_langganan
- status
- created_at
```

Relasi:

* 1 desa → banyak user
* 1 desa → banyak penduduk

---

### 2.2 users

```sql
users
- id (PK)
- desa_id (FK)
- name
- email
- password
- role
- status
- last_login_at
- created_at
```

Role contoh:

* super_admin
* admin_desa
* perangkat
* warga

---

### 2.3 roles & permissions (RBAC)

```sql
roles
- id
- name

permissions
- id
- name

role_permission
- role_id
- permission_id
```

📌 Sangat penting untuk produk komersial.

---

## 3. Modul Kependudukan (MASTER DATA)

### 3.1 keluarga

```sql
keluarga
- id
- desa_id
- no_kk
- alamat
- rt
- rw
- dusun
```

### 3.2 penduduk

```sql
penduduk
- id
- desa_id
- keluarga_id (FK)
- nik
- nama
- jenis_kelamin
- tempat_lahir
- tanggal_lahir
- pendidikan
- pekerjaan
- status_perkawinan
- status_ekonomi
```

Relasi:

* 1 keluarga → banyak penduduk

---

## 4. Modul Administrasi Desa (SURAT)

### 4.1 jenis_surat

```sql
jenis_surat
- id
- desa_id
- nama_surat
- template
- status
```

### 4.2 surat

```sql
surat
- id
- desa_id
- penduduk_id
- jenis_surat_id
- nomor_surat
- status
- tanggal_cetak
- created_by
```

📌 Bisa ditambah `qr_code` untuk validasi.

---

## 5. Modul Layanan Mandiri Warga

### 5.1 pengajuan_surat

```sql
pengajuan_surat
- id
- desa_id
- user_id
- jenis_surat_id
- status
- catatan
- created_at
```

---

## 6. Modul Bansos + SPK

### 6.1 jenis_bantuan

```sql
jenis_bantuan
- id
- desa_id
- nama_bantuan
- tahun
- kuota
```

### 6.2 kriteria_bantuan

```sql
kriteria_bantuan
- id
- desa_id
- nama_kriteria
- bobot
- tipe
```

### 6.3 penilaian_bantuan

```sql
penilaian_bantuan
- id
- desa_id
- penduduk_id
- kriteria_id
- nilai
```

### 6.4 penerima_bantuan

```sql
penerima_bantuan
- id
- desa_id
- penduduk_id
- jenis_bantuan_id
- skor
- status
```

📌 Ini siap untuk SAW / Naive Bayes.

---

## 7. Modul Pengaduan Warga

### 7.1 pengaduan

```sql
pengaduan
- id
- desa_id
- user_id
- judul
- deskripsi
- foto
- status
- created_at
```

---

## 8. Modul Keuangan (Transparansi)

### 8.1 anggaran

```sql
anggaran
- id
- desa_id
- tahun
- total_anggaran
```

### 8.2 realisasi

```sql
realisasi
- id
- desa_id
- anggaran_id
- kegiatan
- nominal
- tanggal
```

---

## 9. Audit & Keamanan (WAJIB PRODUK KOMERSIAL)

### 9.1 audit_logs

```sql
audit_logs
- id
- desa_id
- user_id
- action
- table_name
- record_id
- created_at
```

---

## 10. Relasi Besar (Ringkas)

```
DESA
 ├─ USERS
 ├─ KELUARGA ── PENDUDUK
 ├─ SURAT
 ├─ PENGAJUAN_SURAT
 ├─ BANSOS (KRITERIA, PENILAIAN)
 ├─ PENGADUAN
 └─ KEUANGAN
```

---

# NEXT STEP (DEVELOPMENT ROADMAP)

1️⃣ Implement **Core + Tenant Resolver**
2️⃣ Migration & Seeder master data
3️⃣ Modul Administrasi Desa
4️⃣ Dashboard Kepala Desa
5️⃣ Layanan Mandiri
6️⃣ Bansos + SPK
7️⃣ Keamanan & Billing

---

Dokumen ini adalah **fondasi produk**, bukan final.
ERD ini bisa dikembangkan tanpa refactor besar.

---

# STEP 2 – STRUKTUR DATABASE (FOUNDATION SAAS DESA)

> Fokus: **multi-tenant, scalable, aman, dan siap komersial**

## 2.1 TABEL PLATFORM (GLOBAL / NON-TENANT)

Tabel ini **tidak terikat desa**, hanya ada satu untuk seluruh sistem.

### `platform_owners`

Pemilik aplikasi (kamu / super admin SaaS)

| field      | type      | keterangan |
| ---------- | --------- | ---------- |
| id         | bigint    | PK         |
| name       | string    | nama owner |
| email      | string    | unique     |
| password   | string    | hash       |
| created_at | timestamp |            |

---

### `platform_admins`

Admin internal (support, finance, dll)

| field      | type      | keterangan              |
| ---------- | --------- | ----------------------- |
| id         | bigint    | PK                      |
| name       | string    |                         |
| email      | string    | unique                  |
| password   | string    |                         |
| role       | enum      | super, support, finance |
| created_at | timestamp |                         |

---

### `packages`

Paket langganan desa

| field          | type      |
| -------------- | --------- |
| id             | bigint    |
| name           | string    |
| price          | decimal   |
| duration_month | int       |
| max_users      | int       |
| created_at     | timestamp |

---

### `features`

Daftar fitur sistem

| field       | type            |
| ----------- | --------------- |
| id          | bigint          |
| code        | string (unique) |
| name        | string          |
| description | text            |

---

### `package_features`

Pivot paket ↔ fitur

| package_id | feature_id |
| ---------- | ---------- |

---

## 2.2 TABEL TENANT (DESA)

### `desa`

Ini adalah **inti multi-tenant**

| field      | type      | keterangan      |
| ---------- | --------- | --------------- |
| id         | bigint    | PK              |
| kode       | string    | subdomain       |
| nama       | string    |                 |
| status     | enum      | aktif, nonaktif |
| package_id | bigint    | FK packages     |
| expired_at | date      | langganan       |
| created_at | timestamp |                 |

---

### `desa_domains` (opsional)

Jika nanti pakai custom domain

| field   | type   |
| ------- | ------ |
| id      | bigint |
| desa_id | bigint |
| domain  | string |

---

## 2.3 USER & AUTH (TENANT AWARE)

### `users`

Semua user desa

| field      | type      |
| ---------- | --------- |
| id         | bigint    |
| desa_id    | bigint    |
| name       | string    |
| email      | string    |
| password   | string    |
| created_at | timestamp |

---

### `roles`

Role per desa

| id | desa_id | name |
| -- | ------- | ---- |

### `role_user`

Pivot user ↔ role

| user_id | role_id |
| ------- | ------- |

---

## 2.4 CONTOH MODUL DESA (KEPENDUDUKAN)

### `penduduk`

| field      | type      |
| ---------- | --------- |
| id         | bigint    |
| desa_id    | bigint    |
| nik        | string    |
| nama       | string    |
| alamat     | text      |
| created_at | timestamp |

---

## 2.5 PRINSIP EMAS DESAIN DATABASE

1. **SEMUA DATA DESA WAJIB ADA `desa_id`**
2. Platform owner **TIDAK PUNYA `desa_id`**
3. Jangan pakai satu tabel user untuk owner + desa
4. Tenant isolation via:

   * database
   * global scope

---

Jika kamu setuju dengan struktur ini:
➡️ Step 3: Mapping ERD → Model Laravel
➡️ Step 4: Implementasi Core (TenantResolver, Scope, Auth)
