# Refleksi Project CRUD Laravel

## Apa kesulitan yang Anda temui saat menghubungkan Laravel dengan database?

Beberapa kesulitan yang saya temui saat menghubungkan Laravel dengan database adalah:

- Kesalahan konfigurasi pada file `.env`, khususnya pada bagian `DB_CONNECTION` yang awalnya masih menggunakan sqlite, padahal database yang digunakan adalah MySQL.
- Struktur tabel yang belum sesuai dengan field yang dipanggil di controller, sehingga menyebabkan error seperti "Unknown column".
- Cache konfigurasi Laravel yang belum diperbarui, sehingga perlu menjalankan perintah `php artisan config:clear`.

Kesimpulannya, kendala utama ada pada konfigurasi dan kesesuaian struktur database dengan model dan controller.

---

## Bagaimana perbedaan proses CRUD di Laravel dibandingkan dengan PHP murni?

Perbedaan utama antara CRUD di Laravel dan PHP murni adalah:

### PHP Murni:
- Query SQL ditulis secara manual menggunakan mysqli atau PDO.
- Validasi input dilakukan secara manual.
- Struktur kode sering tercampur antara HTML dan PHP.
- Lebih rentan terhadap kesalahan dan SQL Injection jika tidak ditangani dengan benar.

### Laravel:
- Menggunakan Eloquent ORM sehingga tidak perlu menulis query SQL secara manual.
- Menggunakan konsep MVC (Model, View, Controller) sehingga struktur lebih rapi.
- Validasi lebih mudah menggunakan fitur bawaan Laravel.
- Lebih aman karena menggunakan prepared statement secara otomatis.

Secara keseluruhan, Laravel lebih terstruktur, efisien, dan aman dibandingkan PHP murni.

---

## Bagaimana Anda memastikan keamanan saat melakukan operasi CRUD?

Untuk memastikan keamanan dalam operasi CRUD, saya menerapkan beberapa langkah berikut:

Menggunakan validasi input untuk memastikan data sesuai dengan aturan sebelum disimpan ke database dan menggunakan mass assignment protection dengan mendefinisikan `$fillable` pada model.