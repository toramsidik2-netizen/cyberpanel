<script>
    // Fungsi untuk menjalankan AJAX dan memanggil skrip Bet_History.php setiap 30 detik
    function runBetHistoryScript() {
        // Membuat objek XMLHttpRequest
        var xhr = new XMLHttpRequest();

        // Mengatur metode dan URL untuk permintaan
        xhr.open("GET", "../admin_realtime/bet_histori.php", true);

        // Menangani perubahan status permintaan
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                // Hanya menampilkan pesan di konsol untuk menunjukkan bahwa skrip telah dijalankan
            }
        };

        // Mengirim permintaan
        xhr.send();
    }

    // Memanggil fungsi runBetHistoryScript setiap 30 detik
    setInterval(runBetHistoryScript, 10000); // 30 detik (30,000 milidetik)
</script>

<?php echo $websiteFooterHeader ?>