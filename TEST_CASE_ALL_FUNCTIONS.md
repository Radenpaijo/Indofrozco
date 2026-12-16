# Pengujian Sistem WMS INDOFROZ

## Informasi Pengujian

| Keterangan | Nilai |
|---|---|
| Lingkungan | Local |
| Aplikasi | Laravel WMS INDOFROZ |
| URL | `http://127.0.0.1:8000` |
| Akun Admin | `admin@indofroz.com` |
| Password Uji | `password` |
| Database | Database pengujian atau salinan non-produksi |
| Hasil Pengujian | `PASS`, `FAIL`, atau `BLOCKED` |

## A. Pengujian Login dan Hak Akses

### Tabel 3.1 Pengujian Login dan Hak Akses

| ID TC | Fitur | Skenario Pengujian | Data Uji | Output yang Diharapkan |
|---|---|---|---|---|
| TC-01 | Login | Admin melakukan login menggunakan akun terdaftar | Email dan password admin | Sistem berhasil melakukan autentikasi dan menampilkan dashboard |
| TC-02 | Login | Pengguna memasukkan password yang salah | Email benar dan password salah | Sistem menolak login dan menampilkan pesan kesalahan |
| TC-03 | Login | Pengguna membatalkan proses autentikasi | Pembatalan login | Sistem membatalkan autentikasi dan tidak membuka dashboard |
| TC-04 | Logout | Admin melakukan logout | Sesi login aktif | Sistem mengakhiri sesi dan kembali ke halaman login |
| TC-05 | Manajemen Pengguna | Admin melihat daftar pengguna | Data pengguna | Sistem menampilkan daftar pengguna beserta role |
| TC-06 | Manajemen Pengguna | Admin menambah pengguna baru | Nama, email, password, role, dan permission | Sistem menyimpan pengguna beserta hak akses |
| TC-07 | Manajemen Pengguna | Admin mengubah pengguna | Data pengguna terpilih | Sistem memperbarui role atau permission pengguna |
| TC-08 | Hak Akses | Pengguna non-admin membuka fitur admin | Akun tanpa permission admin | Sistem menolak akses dengan HTTP 403 |
| TC-09 | Hak Akses | Pengguna membuka fitur yang tidak sesuai role | Role pengguna dan route fitur | Sistem menolak aksi atau menyembunyikan menu |
| TC-10 | Profil | Pengguna memperbarui profil dan password | Data profil dan password valid | Sistem menyimpan perubahan akun |

## B. Pengujian Dashboard

### Tabel 3.2 Pengujian Dashboard

| ID TC | Fitur | Skenario Pengujian | Data Uji | Output yang Diharapkan |
|---|---|---|---|---|
| TC-11 | Dashboard | Admin membuka halaman dashboard | Akun admin aktif | Ringkasan barang, stok, transaksi, dan antrean tampil |
| TC-12 | Dashboard | Sistem menampilkan jumlah jenis barang | Data master barang | Total jenis barang sesuai database |
| TC-13 | Dashboard | Sistem menampilkan stok yang perlu restock | Data stok dan stok minimum | Daftar stok restock tampil sesuai kondisi |
| TC-14 | Dashboard | Sistem menampilkan transaksi masuk 30 hari | Data barang masuk | Jumlah transaksi masuk dan stok masuk akurat |
| TC-15 | Dashboard | Sistem menampilkan transaksi keluar 30 hari | Data barang keluar | Jumlah transaksi keluar dan stok keluar akurat |
| TC-16 | Dashboard | Sistem menampilkan antrean dokumen | Data PR, PO, permintaan produksi, dan QC | Jumlah antrean sesuai status dokumen |
| TC-17 | Dashboard | Sistem menampilkan kapasitas rak | Data lokasi dan stok | Terisi, sisa, dan persentase kapasitas akurat |

## C. Pengujian Master Data

### Tabel 3.3 Pengujian Master Data

| ID TC | Fitur | Skenario Pengujian | Data Uji | Output yang Diharapkan |
|---|---|---|---|---|
| TC-18 | Kategori Barang | Admin menambah kategori barang | Nama dan status kategori | Kategori berhasil tersimpan |
| TC-19 | Kategori Barang | Admin mengubah atau menghapus kategori | Data kategori terpilih | Perubahan tersimpan atau penghapusan ditolak jika dipakai |
| TC-20 | Satuan Barang | Admin mengelola satuan barang | Nama dan kode satuan | Satuan tersimpan, diperbarui, atau ditolak jika digunakan |
| TC-21 | Tipe Gudang | Admin menambah atau mengubah tipe gudang | Nama, kode, dan status | Tipe gudang berhasil tersimpan |
| TC-22 | Gudang | Admin menambah gudang baru | Nama, kode, tipe, dan status gudang | Gudang berhasil tersimpan |
| TC-23 | Gudang | Admin menghapus gudang yang masih memiliki lokasi | Gudang dengan lokasi/rak | Sistem menolak penghapusan |
| TC-24 | Lokasi/Rak | Admin menambah lokasi/rak | Gudang, kode, nama, kapasitas, dan satuan | Lokasi/rak berhasil tersimpan |
| TC-25 | Lokasi/Rak | Kapasitas dikurangi kurang dari stok terisi | Kapasitas baru lebih kecil | Sistem menolak perubahan |
| TC-26 | Supplier | Admin menambah atau mengubah supplier | Nama, kontak, alamat, dan status | Data supplier tersimpan |
| TC-27 | Supplier | Admin menghapus supplier yang memiliki PO | Supplier terkait riwayat PO | Supplier dinonaktifkan |
| TC-28 | Barang | Admin menambah barang dengan data lengkap | Kode, nama, kategori, satuan, lokasi, dan stok minimum | Barang tersimpan dengan stok awal nol |
| TC-29 | Barang | Admin menggunakan kode barang duplikat | Kode barang sudah terdaftar | Sistem menolak dan menampilkan validasi |
| TC-30 | Barang | Stok minimum melebihi kapasitas rak | Stok minimum lebih besar dari kapasitas | Sistem menolak penyimpanan |
| TC-31 | Barang | Admin mengubah atau menghapus barang | Data barang terpilih | Perubahan tersimpan atau barang dinonaktifkan jika memiliki riwayat |

## D. Pengujian Procurement

### Tabel 3.4 Pengujian Procurement

| ID TC | Fitur | Skenario Pengujian | Data Uji | Output yang Diharapkan |
|---|---|---|---|---|
| TC-32 | Permintaan Pembelian | Gudang membuat PR valid | Barang dan jumlah positif | PR berstatus pending dan nomor unik terbentuk |
| TC-33 | Permintaan Pembelian | Gudang membuat PR tanpa item atau jumlah tidak valid | Item kosong, jumlah nol, atau negatif | Sistem menolak dengan validasi |
| TC-34 | Permintaan Pembelian | Gudang membatalkan PR pending | PR berstatus pending | Status PR berubah menjadi dibatalkan |
| TC-35 | Permintaan Pembelian | Gudang membatalkan PR yang sudah diproses | PR berstatus di_po | Sistem menolak pembatalan |
| TC-36 | Purchase Order | Purchasing membuat PO berdasarkan PR | Supplier, barang, jumlah, harga, dan pajak | PO tersimpan dan PR berubah menjadi di_po |
| TC-37 | Purchase Order | Barang atau jumlah PO melebihi PR | Barang tidak tercantum atau jumlah berlebih | Sistem menolak PO |
| TC-38 | Purchase Order | Sistem menghitung diskon dan PPN | Subtotal, diskon, dan persentase pajak | Total, diskon, dan PPN akurat |
| TC-39 | Purchase Order | Purchasing membatalkan PO sebelum penerimaan | PO dikirim tanpa barang masuk | PO dibatalkan dan PR kembali pending |
| TC-40 | Purchase Order | Purchasing membatalkan PO setelah penerimaan | PO memiliki barang masuk | Sistem menolak pembatalan |

## E. Pengujian Gudang dan Inventori

### Tabel 3.5 Pengujian Gudang dan Inventori

| ID TC | Fitur | Skenario Pengujian | Data Uji | Output yang Diharapkan |
|---|---|---|---|---|
| TC-41 | Barang Masuk | Gudang mencatat penerimaan barang manual atau PO | Surat jalan, PO, barang, rak, dan jumlah | Stok bertambah, batch dan ledger tersimpan |
| TC-42 | Barang Masuk | Penerimaan menggunakan data kosong atau jumlah tidak valid | Field kosong, jumlah nol, atau negatif | Sistem menolak dengan validasi |
| TC-43 | Barang Masuk | Jumlah penerimaan melebihi sisa PO | Jumlah lebih besar dari sisa PO | Sistem menolak dan transaksi di-rollback |
| TC-44 | Barang Masuk | Penerimaan dilakukan sebagian atau penuh | Jumlah sebagian atau jumlah penuh | PO berubah menjadi diterima sebagian atau selesai |
| TC-45 | QC Inbound | Gudang mengisi checklist QC inbound | Checklist kendaraan, kemasan, suhu, dan status QC | QC inspection tersimpan |
| TC-46 | Barang Keluar | Gudang mencatat pengeluaran barang manual | Barang dan jumlah dalam stok | Stok berkurang dan batch FEFO terpotong |
| TC-47 | Barang Keluar | Jumlah pengeluaran melebihi stok | Jumlah pengeluaran lebih besar dari stok | Sistem menolak pengeluaran |
| TC-48 | Permintaan Produksi | Produksi mengajukan permintaan barang | Barang dan jumlah valid | Permintaan berstatus pending |
| TC-49 | Persetujuan Produksi | Gudang menyetujui atau menolak permintaan | Permintaan pending, stok cukup atau kurang | Permintaan selesai atau ditolak, stok hanya berubah saat disetujui |
| TC-50 | Stock Opname, Adjustment, dan Mutasi | Gudang mengelola opname, koreksi, dan pemindahan stok | Gudang, lokasi, batch, fisik, alasan, dan jumlah | Data stok diperbarui aman, total mutasi tetap, dan stok negatif ditolak |
