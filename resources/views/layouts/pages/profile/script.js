// Tunggu sampai halaman selesai loading
document.addEventListener('DOMContentLoaded', function() {
    
    // Ambil elemen yang diperlukan
    const dashboardLink = document.querySelector('.dashboard-link');
    const splashScreen = document.querySelector('.splash-screen');
    
    // Cek dulu apakah elemennya ada di halaman ini
    if (dashboardLink && splashScreen) {
        
        // Tambahkan event listener ke tombol dashboard
        dashboardLink.addEventListener('click', function(e) {
            e.preventDefault(); // Cegah link bekerja langsung
            
            // Tampilkan splash screen
            splashScreen.classList.add('active');
            
            // Setelah 1.5 detik, lanjutkan ke halaman dashboard
            setTimeout(function() {
                // Redirect ke halaman yang diinginkan
                window.location.href = dashboardLink.getAttribute('href');
            }, 1500); // 1500 milidetik = 1.5 detik
        });
    }
});