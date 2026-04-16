@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-md-12">
                <div class="card shadow-sm rounded p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <!-- Foto Profil -->
                        <div class="d-flex align-items-center">
                            <img id="profileImage" 
                                 src="{{ asset('img/avatar.jpg') }}" 
                                 alt="Profile Image" 
                                 class="rounded-circle border border-secondary"
                                 style="width: 100px; height: 100px; object-fit: cover; margin-right: 20px;"
                                 onerror="this.src='{{asset('img/avatar.jpg')}}'">
                            <div>
                                <h3 id="userName" class="card-title mb-1">Loading...</h3>
                                <p id="userEmail" class="text-muted mb-0">Loading...</p>
                            </div>
                        </div>
                        <!-- Button Edit Profile -->
                        <button class="btn btn-primary rounded-pill fw-bold px-4" onclick="editProfile()">Edit Profile</button>
                    </div>

                    <!-- Informasi Peternakan dan Kontak -->
                    <div class="row mt-4">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <h5 class="text-primary">Informasi Peternakan</h5>
                            <p><strong>Nama Peternakan:</strong> <span id="namaPeternakan">Loading...</span></p>
                            <p><strong>Alamat:</strong> <span id="alamatPeternakan">Loading...</span></p>
                        </div>
                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <h5 class="text-primary">Informasi Kontak</h5>
                            <p><strong>No. Telepon:</strong> <span id="noTelepon">Loading...</span></p>
                            <p><strong>Bergabung Sejak:</strong> <span id="joinDate">Loading...</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Tambahkan konstanta untuk API URL
    const API_URL = 'http://127.0.0.1:8000';

    // Fungsi yang diperlukan
    function getUserData() {
        const userData = localStorage.getItem('user_data');
        return userData ? JSON.parse(userData) : null;
    }

    function getProfileImage() {
        try {
            const userData = getUserData();
            console.log('User Data:', userData);
            
            if (userData && userData.foto) {
                return `${API_URL}/storage/${userData.foto}`;
            }
            
            console.log('No photo found, using default');
            return '{{asset("img/avatar.jpg")}}';
        } catch (error) {
            console.error('Error getting profile image:', error);
            return '{{asset("img/avatar.jpg")}}';
        }
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const token = localStorage.getItem('token');
        
        if (!token) {
            alert('Silakan login terlebih dahulu');
            window.location.href = '/login';
            return;
        }

        try {
            const response = await axios.get(`${API_URL}/api/profile`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            if (response.status === 200) {
                const user = response.data.data;
                
                // Simpan data user ke localStorage
                localStorage.setItem('user_data', JSON.stringify(user));
                
                // Update foto profil menggunakan fungsi getProfileImage
                const profilePageImage = document.querySelector('.card .rounded-circle');
                if (profilePageImage) {
                    profilePageImage.src = getProfileImage();
                    
                    // Tambahkan error handler
                    profilePageImage.onerror = function() {
                        console.log('Error loading profile page image');
                        this.src = '{{asset("img/avatar.jpg")}}';
                    };
                }
                
                // Update informasi lainnya
                document.getElementById('userName').textContent = user.nama || 'Nama tidak ditemukan';
                document.getElementById('userEmail').textContent = user.email || 'Email tidak ditemukan';
                document.getElementById('namaPeternakan').textContent = user.nama_peternakan || 'N/A';
                document.getElementById('alamatPeternakan').textContent = user.alamat_peternakan || 'N/A';
                document.getElementById('noTelepon').textContent = user.no_telepon || 'N/A';
                document.getElementById('joinDate').textContent = user.created_at ? formatTanggal(user.created_at) : 'N/A';
            }
        } catch (error) {
            console.error('Error:', error.response?.data || error.message);
            alert('Terjadi kesalahan saat memuat data pengguna.');
        }
    });

    function formatTanggal(tanggal) {
        const bulan = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        const dateObj = new Date(tanggal);
        const hari = dateObj.getDate();
        const bulanNama = bulan[dateObj.getMonth()];
        const tahun = dateObj.getFullYear();

        return `${hari} ${bulanNama} ${tahun}`;
    }

    function editProfile() {
        window.location.href = '/edit_profile';
    }
</script>
@endsection
