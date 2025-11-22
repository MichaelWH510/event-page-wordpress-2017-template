Technical Test Wordpress 
  Installasi
  1. pastikan sudah menginstall wordpress di xampp
  2. masuk ke folder theme twentyseventeen dan pastikan theme sudah aktif
  3. salin file event-page.php ke dalam folder tema twentyseventeen
  4. buat page baru di wordpress admin
  5. beri judul pada page baru tersebut dan pilih template event page

  cara menjalankan
  1. publish page baru secara private/public
  2. kunjungi page tersebut
  3. operasikan sort, dan test responsi

## Penjelasan Singkat Logic

- Dummy Event Array  
Array `$events` menyimpan daftar event (nama, tanggal, lokasi, harga).  

- Sorting  
Dropdown `sort` menggunakan method GET, lalu `usort()` menyortir array berdasarkan harga.

- Total Event  
Menggunakan `count($events)` untuk menampilkan jumlah event.  
Bisa juga menggunakan shortcode `[simple_event_count]` agar lebih fleksibel.

- Frontend
Layout dibuat dengan CSS Grid agar responsive di berbagai ukuran layar.
