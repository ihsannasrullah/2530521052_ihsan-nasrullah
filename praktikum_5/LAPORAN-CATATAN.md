# Catatan Praktikum dan Refleksi

## Tugas 1 — Access Modifier
`public` dapat diakses dari luar class. `protected` dapat diakses dari class sendiri dan turunannya. `private` hanya dapat diakses langsung dari class tempat properti didefinisikan. Getter dapat memberi akses baca secara terkontrol.

## Tugas 2 — Buku
Kode buku hanya dapat dibaca. Judul wajib diisi. Stok tidak boleh negatif. `tambahStok()` dan `kurangiStok()` memeriksa jumlah sebelum mengubah stok.

## Tugas 3 — Refactoring CRUD
Properti Mahasiswa dibuat private. `index.php` menggunakan getter untuk membaca data dan constructor/setter tervalidasi untuk membentuk object. NIM tidak dapat diubah setelah object dibuat. `DataMahasiswa` menyediakan tambah, semua, cari, ubah, dan hapus. Penyimpanan menggunakan PHP Session, bukan MySQL.

## Refleksi
1. Private saja belum cukup karena private hanya membatasi akses langsung. Constructor dan setter tetap perlu validasi agar object selalu valid.
2. Setter tidak perlu dibuat jika nilai tidak boleh berubah setelah object dibuat, misalnya NIM atau kode buku.
3. `tambahStok()` dan `kurangiStok()` lebih aman daripada `setStok()` bebas karena keduanya menegakkan aturan jumlah positif dan stok mencukupi.
4. `__get()`/`__set()` tidak wajib. Enkapsulasi dapat dilakukan dengan properti private dan method public yang dirancang dengan validasi.
5. Akses langsung seperti `$m->nama` harus diganti menjadi `$m->getNama()`. Perubahan dilakukan melalui setter atau method yang tersedia agar validasi tetap berjalan.
