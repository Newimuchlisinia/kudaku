<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>KudaKu | Registrasi</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body>
    <div class="form-container">
        <div class="card p-4">
            <h2 class="text-center">Registrasi</h2>
            <form id="registerForm" enctype="multipart/form-data">
                @csrf
                <!-- Form Fields -->
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-home"></i></span>
                        <input type="text" class="form-control" id="nama_peternakan" name="nama_peternakan" placeholder="Nama Peternakan" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email Peternakan" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-map-marker-alt"></i></span>
                        <input type="text" class="form-control" id="alamat_peternakan" name="alamat_peternakan" placeholder="Alamat Peternakan" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-phone"></i></span>
                        <input type="text" class="form-control" id="no_telepon" name="no_telepon" placeholder="Nomor Telepon" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-key"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Verifikasi Password" required>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-image"></i></span>
                        <input type="file" class="form-control" name="foto">
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Daftar</button>
                </div>
                <div class="text-center mt-3">
                    <small>Sudah punya akun? <a href="{{ route('login') }}" class="text-primary">Login di sini</a></small>
                </div>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            const formData = new FormData(this);

            try {
                const response = await fetch('http://127.0.0.1:8000/api/register', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                const result = await response.json();

                if (response.ok) {
                    localStorage.setItem('access_token', result.data.token);
                    localStorage.setItem('user_data', JSON.stringify(result.data));

                    // Sweet Alert untuk sukses
                    await Swal.fire({
                        icon: 'success',
                        title: 'Registrasi Berhasil!',
                        text: 'Selamat datang di KudaKu',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });

                    window.location.href = '/login';
                } else {
                    // Sweet Alert untuk error dengan pesan dari server
                    Swal.fire({
                        icon: 'error',
                        title: 'Registrasi Gagal',
                        text: result.message || 'Terjadi kesalahan saat registrasi',
                        confirmButtonColor: '#3085d6'
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                // Sweet Alert untuk error network/server
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan saat menghubungi server',
                    confirmButtonColor: '#3085d6'
                });
            }
        });
    </script>
</body>
</html>
