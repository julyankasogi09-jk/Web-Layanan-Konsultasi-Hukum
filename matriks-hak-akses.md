# Matriks Hak Akses Pengguna — Ahmad Handoko Law Office

> Legenda: **C** = Create | **R** = Read | **U** = Update | **D** = Delete | **—** = Tidak ada akses

---

## 1. Matriks CRUD per Entitas

| Entitas / Modul | Klien | Sekretaris (Admin) | Pengacara |
|---|:---:|:---:|:---:|
| **Registrasi Akun** | C | — | — |
| **Profil Sendiri** | R, U | R, U | R, U |
| **Kelola User** | — | C, R, U, D | — |
| **Formulir Konsultasi** | C, R | C, R, U, D | R |
| **Verifikasi Formulir** | — | U | — |
| **Penugasan Pengacara** | — | U | — |
| **Jadwal Temu** | R | C, R, U | R, U |
| **Kontrak Kesepakatan** | R (unduh) | C, R, U, D | R |
| **Pembayaran (Tagihan)** | R | C, R, U, D | R |
| **Upload Bukti Bayar** | C | — | — |
| **Verifikasi Pembayaran** | — | U | — |
| **Chat Konsultasi** | C, R | R | C, R |
| **Kategori Kasus** | R | C, R, U, D | R |
| **Laporan Kasus** | — | R (cetak) | R (kasus sendiri) |
| **Laporan Pembayaran** | — | R (cetak) | — |
| **Pengaturan QRIS** | — | C, R, U | — |

---

## 2. Matriks Akses per Peran (Ringkasan)

| Hak Akses | Klien | Sekretaris | Pengacara |
|---|:---:|:---:|:---:|
| Lihat dashboard sendiri | ✅ | ✅ | ✅ |
| Ajukan konsultasi baru | ✅ | ✅ | ❌ |
| Lihat semua kasus | ❌ | ✅ | ❌ (hanya milik sendiri) |
| Approve/tolak formulir | ❌ | ✅ | ❌ |
| Assign pengacara ke kasus | ❌ | ✅ | ❌ |
| Buat tagihan pembayaran | ❌ | ✅ | ❌ |
| Bayar via QRIS | ✅ | ❌ | ❌ |
| Upload bukti pembayaran | ✅ | ❌ | ❌ |
| Konfirmasi lunas | ❌ | ✅ | ❌ |
| Upload kontrak/dokumen | ❌ | ✅ | ❌ |
| Chat dengan klien | ❌ | ✅ (monitor) | ✅ |
| Cetak laporan | ❌ | ✅ | ❌ |
| Kelola pengaturan sistem | ❌ | ✅ | ❌ |

---

## 3. Alur Utama Sistem

```mermaid
flowchart TD
    A[Klien daftar & login] --> B[Ajukan Formulir Konsultasi]
    B --> C{Sekretaris verifikasi}
    C -->|Ditolak| D[Klien diberi notifikasi]
    C -->|Disetujui| E[Sekretaris assign Pengacara]
    E --> F[Jadwal Temu dibuat]
    F --> G[Klien & Pengacara Chat]
    G --> H[Sekretaris upload Kontrak]
    H --> I[Sekretaris buat Tagihan]
    I --> J[Klien scan QRIS & upload bukti]
    J --> K{Sekretaris verifikasi bayar}
    K -->|Lunas| L[Kasus Selesai]
    K -->|Kurang| J
```

---

## 4. Entitas Database

| Tabel | Dikelola oleh |
|---|---|
| `user_roles` | Sistem (seeder) |
| `users` | Sekretaris + Self |
| `kategori_kasus` | Sekretaris |
| `formulir_konsultasi` | Klien + Sekretaris |
| `kontrak_kesepakatan` | Sekretaris |
| `pembayaran` | Sekretaris + Klien (upload bukti) |
| `pesan_chat` | Klien + Pengacara |
| `payment_settings` | Sekretaris |
