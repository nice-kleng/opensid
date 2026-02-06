## Struktur Folder Product SaaS Sistem Informasi Desa
app/
├── Core/
│   ├── Tenant/
│   │   ├── TenantResolver.php
│   │   ├── TenantScope.php
│   │   └── TenantService.php
│   ├── Auth/
│   ├── Services/
│   └── Traits/
│
├── Platform/                ← SUPER ADMIN (OWNER)
│   ├── Controllers/
│   │   ├── Auth/
│   │   └── DashboardController.php
│   ├── Models/
│   │   └── PlatformUser.php
│   ├── Services/
│   └── Routes/
│
├── Modules/                 ← SEMUA FITUR DESA
│   ├── Desa/
│   │   ├── Models/
│   │   ├── Controllers/
│   │   ├── Routes/
│   │   ├── Services/
│   │   └── routes.php
│   │
│   ├── Kependudukan/
│   ├── Administrasi/
│   ├── Mandiri/
│   ├── Bansos/
│   ├── Keuangan/
│   ├── Pengaduan/
│   └── UMKM/
│
├── Models/                  ← MODEL GLOBAL (DESA, DLL)
│   ├── Desa.php
│   └── PaketLangganan.php
