<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Animation</title>
    
    <!-- CSS Styles Internal -->
    <style>
        /* Style untuk splash screen (awalnya disembunyikan) */
        .splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;            /* Mulai dari transparan */
            pointer-events: none;  /* Agar tidak mengganggu klik */
            transition: opacity 0.5s ease; /* Efek fade halus */
            z-index: 9999;         /* Pasti di atas semua elemen */
        }

        /* Tulisan Dashboard */
        .splash-screen h1 {
            font-family: 'Arial', sans-serif;
            color: #333;
            font-size: 3rem;
        }

        /* Kelas ini akan ditambahkan via JavaScript untuk memunculkan animasi */
        .splash-screen.active {
            opacity: 1;
            pointer-events: all;
        }

        /* Style untuk tombol (optional) */
        .dashboard-link {
            display: inline-block;
            padding: 15px 30px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Tombol Dashboard -->
    <a href="/dashboard" class="dashboard-link">Pergi ke Dashboard</a>

    <!-- Overlay untuk animasi putih -->
    <div class="splash-screen">
        <h1>Dashboard</h1>
    </div>

    <!-- JavaScript Internal -->
    <script>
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
    </script>
</body>
</html>