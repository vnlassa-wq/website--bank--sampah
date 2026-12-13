SISTEM INFORMASI BANK SAMPAH - PHP & MYSQL

KEBUTUHAN
- XAMPP (Apache dan MySQL)
- Browser
- Visual Studio Code (opsional)

CARA MEMASANG
1. Ekstrak folder bank_sampah ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, pilih file database.sql dari folder proyek, lalu klik Go/Kirim.
5. Pastikan pengaturan koneksi.php sesuai dengan MySQL Anda:
   host=localhost, db=db_bank_sampah, user=root, password kosong (default XAMPP).
6. Buka http://localhost/bank_sampah/

CARA LOGIN
- Username: isi nama apa saja.
- Password: isi angka apa saja, misalnya 12345.
- Ini adalah MODE DEMO terbuka sesuai permintaan. Login tidak memverifikasi akun dan tidak menyimpan password.

MENU
- Dashboard: ringkasan data.
- Data Nasabah: tambah dan hapus nasabah.
- Jenis Sampah: tambah dan hapus jenis serta harga.
- Transaksi Setoran: catat setoran dan otomatis menambah saldo.
- Penarikan Saldo: mengurangi saldo nasabah.
- Laporan: riwayat transaksi dan cetak.

CATATAN KEAMANAN
Mode login terbuka hanya cocok untuk tugas/praktik lokal. Jangan unggah ke internet atau gunakan untuk data/uang sungguhan. Untuk pemakaian nyata, gunakan akun terdaftar, password yang di-hash, hak akses, CSRF protection, validasi tambahan, dan audit transaksi.
