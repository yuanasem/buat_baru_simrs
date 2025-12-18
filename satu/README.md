# Satu — Combined SIM RS (tegar + nasywa)

Ringkasan:
- Folder ini menggabungkan fitur `tegar` (admin & dokter) dan `nasywa` (perawat) menggunakan model antrian per-poli.

Langkah instalasi:
1. Salin file ke htdocs dan sesuaikan `koneksi.php` DB credentials.
2. Jalankan migration SQL: `mysql -u root -p simrs < migrations/create_poli_antrian.sql` (ubah DB name jika perlu).
3. Buka `pendaftaran.php` untuk pendaftaran pasien per-poli.
4. Buka `layar_antrian.php` untuk melihat antrian per-poli.

Endpoints:
- `get_poli.php` - Daftar poli
- `get_antrian.php?poli=A` - Ambil antrian poli A (atau ?poli=ALL)
- `proses_daftar.php` - POST form pendaftaran
- `update_status.php` - POST JSON {id, status} untuk update status

Catatan:
- Pastikan tabel `antrian` sudah dibuat. Nomor antrian dihitung per poli per hari.
- Untuk integrasi lebih lanjut, saya akan update dashboard `nasywa` & `tegar` pages agar memakai endpoints ini.

Schema changes (new):
- Migration now creates separate per-poli tables: `poli_anak`, `poli_jantung`, `poli_penyakit_dalam`, `poli_gigi`, `poli_syaraf` (used for storing doctors/notes).
- The `poli` master table now uses codes: `A` (Anak), `J` (Jantung), `S` (Syaraf), `P` (Penyakit Dalam), `G` (Gigi).
- `antrian` table added `dokter_tujuan` column and seed data. To apply migration, run `migrate.php` or import `migrations/create_poli_antrian.sql`.
