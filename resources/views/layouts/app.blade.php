<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KudaKu') }}</title>

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Scripts -->
    @vite('resources/js/app.js')
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <div class="container-fluid fixed-top">
        <div class="container topbar bg-primary d-none d-lg-block">
            <div class="d-flex justify-content-between">
                <div class="top-info ps-2">
                    <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#" class="text-white">siriuscorporation@gmail.com</a></small>
                </div>
            </div>
        </div>
        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl">
                <a href="#" class="navbar-brand d-flex align-items-center">
                    <img src="{{ asset('img/logo.png') }}" alt="KudaKu Logo" style="height: 40px; margin-right: 10px;">
                    <h1 class="text-primary display-6 mb-0">KudaKu</h1>
                </a>
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="{{ route('home') }}" class="nav-item nav-link {{ Route::is('home') ? 'active' : '' }}">Home</a>
                        <a href="{{ route('asisten_kuda') }}" class="nav-item nav-link {{ Route::is('asisten_kuda') ? 'active' : '' }}">Asisten Kuda</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle {{ Route::is('kuda*') || Route::is('jadwal_pacu*') || Route::is('jadwal_pemeriksaan*') || Route::is('petugas*') ? 'active' : '' }}" data-bs-toggle="dropdown">Data</a>
                            <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                <a href="{{ route('kuda') }}" class="dropdown-item {{ Route::is('kuda*') ? 'active' : '' }}">Kuda</a>
                                <a href="{{ route('jadwal_pacu') }}" class="dropdown-item {{ Route::is('jadwal_pacu*') ? 'active' : '' }}">Pacu</a>
                                <a href="{{ route('jadwal_pemeriksaan') }}" class="dropdown-item {{ Route::is('jadwal_pemeriksaan*') ? 'active' : '' }}">Pemeriksaan</a>
                                <a href="{{ route('petugas') }}" class="dropdown-item {{ Route::is('petugas*') ? 'active' : '' }}">Petugas</a>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex m-3 me-0">
                        <div class="dropdown my-auto">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <img id="profileImage" src="{{asset('img/avatar.jpg')}}" alt="Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end mt-2">
                                <li><a class="dropdown-item" href="#" onclick="handleProfileClick(event)">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" id="logoutButton">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <div class="input-group w-75 mx-auto d-flex">
                        <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->

    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-6 mt-5 text-center">
        <div class="container py-5">
            <div class="row g-5">
                <div class="footer-item">
                    <h4 class="text-light mb-3">Contact</h4>
                    <p>Email: siriuscorporation@gmail.com</p>
                    <p>Phone: +628 9567-898-765</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>KudaKu</a>, All right reserved.</span>
                </div>
                <div class="col-md-6 my-auto text-center text-md-end text-white">
                    Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a class="border-bottom" href="https://themewagon.com">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/easing/easing.min.js')}}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{ asset('lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js')}}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('js/main.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
// Tambahkan konfigurasi base URL
axios.defaults.baseURL = 'http://127.0.0.1:8000';

document.getElementById('logoutButton').addEventListener('click', function(event) {
    event.preventDefault();
    
    const token = localStorage.getItem('token');
    
    localStorage.removeItem('token');

        window.location.href = '/login';
        return;

    // axios.post('/api/logout', {}, {
    //     headers: {
    //         'Authorization': `Bearer ${token}`,
    //         'Accept': 'application/json'
    //     }
    // })
    // .then(response => {
    //     // Hanya logout jika request berhasil
    //     localStorage.removeItem('token');
    //     window.location.href = '/login';
    // })
    // .catch(error => {
    //     console.error('Logout error:', error);
    //     // Tampilkan pesan error ke user
    //     alert('Gagal logout. Silakan coba lagi.');
    // });
});

function handleProfileClick(event) {
    event.preventDefault();
    const token = localStorage.getItem('token');
    
    console.log('Current token:', token); // Debug token

    if (!token) {
        alert('Silakan login terlebih dahulu untuk melihat profile');
        return;
    }

    // Langsung arahkan ke profile
    window.location.href = '/profile';

    /* Atau jika tetap ingin mengecek API terlebih dahulu:
    axios.get('http://127.0.0.1:8000/api/user/profile', { // Sesuaikan dengan endpoint yang benar
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        window.location.href = '/profile';
    })
    .catch(error => {
        console.error('Profile check failed:', error);
        if (error.response?.status === 401) {
            localStorage.removeItem('token');
            alert('Sesi Anda telah berakhir. Silakan login kembali.');
        } else {
            alert('Terjadi kesalahan saat mengakses profile.');
        }
    });
    */
}

function getUserData() {
    const userData = localStorage.getItem('user_data');
    return userData ? JSON.parse(userData) : null;
}

function getProfileImage() {
    try {
        const userData = getUserData();
        console.log('User Data:', userData);
        
        // Langsung cek foto dari userData karena struktur responsenya flat
        if (userData && userData.foto) {
            // Gunakan path lengkap ke folder storage
            return `http://127.0.0.1:8000/storage/${userData.foto}`;
        }
        
        console.log('No photo found, using default');
        return '{{asset("img/avatar.jpg")}}';
    } catch (error) {
        console.error('Error getting profile image:', error);
        return '{{asset("img/avatar.jpg")}}';
    }
}

// Debug helper
document.addEventListener('DOMContentLoaded', function() {
    const profileImage = document.getElementById('profileImage');
    if (profileImage) {
        const imageSrc = getProfileImage();
        console.log('Setting profile image src to:', imageSrc);
        profileImage.src = imageSrc;
        
        // Tambahkan error handler
        profileImage.onerror = function() {
            console.log('Error loading image, falling back to default');
            this.src = '{{asset("img/avatar.jpg")}}';
        };
    }
});
</script>
@stack('scripts')
</body>

</html>

