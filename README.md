Fitur Utama
1. Dashboard
Ringkasan transaksi hari ini (jumlah kendaraan, total tonase)
Grafik statistik mingguan/bulanan (Chart.js)
Daftar kendaraan yang sedang dalam proses (sudah timbang masuk, belum timbang keluar)
2. Manajemen Data Master
Supir — CRUD (nama, no. KTP, no. HP, alamat)
Kendaraan — CRUD (no. polisi, jenis kendaraan, kapasitas)
Supplier/Petani — CRUD (nama, alamat, no. HP, tipe: plasma/swadaya)
3. Transaksi Timbangan (Fitur Utama)
Timbang Masuk (Bruto) — Input: no. tiket, tanggal, jam, no. polisi, supir, supplier, berat bruto
Timbang Keluar (Tara) — Input: cari tiket, berat tara → otomatis hitung netto
Perhitungan otomatis: Netto = Bruto - Tara
Status tiket: Pending (baru masuk) / Completed (sudah keluar)
Cetak tiket/bon timbangan (print-friendly layout)
4. Laporan
Laporan Harian — Semua transaksi per tanggal
Laporan Periodik — Filter berdasarkan rentang tanggal
Laporan Per Supplier — Rekap tonase per supplier
Laporan Per Kendaraan — Rekap tonase per kendaraan
Export ke CSV
5. Pengaturan
Nama pabrik/perusahaan, alamat, logo (untuk header laporan & tiket)
Harga TBS per kg (opsional, untuk kalkulasi nilai)
