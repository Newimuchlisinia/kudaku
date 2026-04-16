@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const token = localStorage.getItem('token');
    const API_URL = 'http://127.0.0.1:8000';
    
    if (!token) {
        window.location.href = '/login';
    }

    const kudaId = window.location.pathname.split('/').pop();

    function formatDate(dateString) {
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', options); // 'id-ID' for Indonesian locale
    }

    // Fungsi untuk format waktu 12 jam (AM/PM)
    function formatTime(timeString) {
        const [hours, minutes] = timeString.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const hour12 = hour % 12 || 12;
        return `${hour12}:${minutes} ${ampm}`;
    }

    async function loadKudaDetail() {
        try {
            const response = await axios.get(`${API_URL}/api/kuda/${kudaId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                }
            });

            if (response.status === 200) {
                const kuda = response.data;

                // Fungsi untuk kapitalisasi huruf pertama
                function capitalizeFirstLetter(string) {
                    return string.charAt(0).toUpperCase() + string.slice(1);
                }

                // Update foto kuda
                const kudaImage = document.querySelector('.img-fluid.rounded');
                if (kuda.foto) {
                    kudaImage.src = `${API_URL}/storage/${kuda.foto}`;
                } else {
                    kudaImage.src = '/img/image.png'; // Default image
                }

                document.getElementById('namaKuda').textContent = kuda.nama_kuda;
                document.getElementById('kondisi').textContent = capitalizeFirstLetter(kuda.status_kuda);
                document.getElementById('statusKesehatan').textContent = capitalizeFirstLetter(kuda.status_kesehatan);
                document.getElementById('tanggalLahir').textContent = formatDate(kuda.tanggal_lahir);
                document.getElementById('jenisKelamin').textContent = kuda.jenis_kelamin;
                document.getElementById('tinggiBadan').textContent = `${kuda.tinggi} cm`;
                document.getElementById('beratBadan').textContent = `${kuda.berat} kg`;
                document.getElementById('tanggalMasuk').textContent = formatDate(kuda.tanggal_masuk_peternakan);

                document.getElementById('editKudaLink').href = `/edit_kuda/${kuda.id}`;
            }
        } catch (error) {
            console.error('Error:', error);
            if (error.response?.status === 401 || error.response?.status === 403) {
                localStorage.removeItem('token');
                window.location.href = '/login';
            } else if (error.response?.status === 404) {
                window.location.href = '/kuda';
            }
        }
    }

    // Fungsi untuk memuat data pacu
    async function loadPacuData(kudaId) {
        try {
            const response = await axios.get(`http://127.0.0.1:8000/api/riwayat_pacu/kuda/${kudaId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            
            const pacuTableBody = document.querySelector('#nav-about tbody');
            pacuTableBody.innerHTML = '';
            
            if (response.data.length === 0) {
                pacuTableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center">Belum ada riwayat pacu</td>
                    </tr>
                `;
                return;
            }
            
            response.data.forEach((pacu, index) => {
                // Format waktu ke 12 jam (AM/PM)
                const waktuMulai = formatTime(pacu.waktu_mulai);
                const waktuSelesai = formatTime(pacu.waktu_selesai);
                const waktu = `${waktuMulai} - ${waktuSelesai}`;

                // Kapitalisasi status
                const status = pacu.status.charAt(0).toUpperCase() + pacu.status.slice(1);
                
                // Set warna badge berdasarkan status (menggunakan warna warning untuk terlaksana)
                const badgeClass = pacu.status === 'terlaksana' ? 'bg-warning text-white' : 'bg-danger text-white';
                
                pacuTableBody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${formatDate(pacu.tanggal)}</td>
                        <td>${waktu}</td>
                        <td>${pacu.lokasi}</td>
                        <td>${pacu.nama_joki}</td>
                        <td>${pacu.kontak_joki}</td>
                        <td>
                            <span class="badge ${badgeClass}">
                                ${status}
                            </span>
                        </td>
                        <td>
                            <a href="/edit_riwayat_pacu/${pacu.id}" class="btn btn-warning btn-sm me-2 text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button onclick="deleteRiwayatPacu(${pacu.id})" class="btn btn-danger btn-sm text-white">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </td>
                    </tr>
                `;
            });
        } catch (error) {
            console.error('Error loading pacu data:', error);
        }
    }

    // Tambahkan fungsi untuk menghapus riwayat pacu
    async function deleteRiwayatPacu(id) {
        try {
            const result = await Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data riwayat pacu akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            });

            if (result.isConfirmed) {
                await axios.delete(`http://127.0.0.1:8000/api/riwayat_pacu/${id}`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                });

                await Swal.fire(
                    'Terhapus!',
                    'Riwayat pacu berhasil dihapus.',
                    'success'
                );

                // Reload data
                loadPacuData(kudaId);
            }
        } catch (error) {
            console.error('Error deleting riwayat pacu:', error);
            Swal.fire(
                'Gagal!',
                'Terjadi kesalahan saat menghapus riwayat pacu.',
                'error'
            );
        }
    }

    // Fungsi untuk memuat data pemeriksaan
    async function loadPemeriksaanData(kudaId) {
        try {
            const response = await axios.get(`http://127.0.0.1:8000/api/riwayat_pemeriksaan/kuda/${kudaId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            
            const pemeriksaanTableBody = document.querySelector('#nav-mission tbody');
            pemeriksaanTableBody.innerHTML = '';
            
            if (response.data.length === 0) {
                pemeriksaanTableBody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center">Belum ada riwayat pemeriksaan</td>
                    </tr>
                `;
                return;
            }
            
            response.data.forEach((pemeriksaan, index) => {
                // Kapitalisasi status
                const status = pemeriksaan.status_pemeriksaan.charAt(0).toUpperCase() + 
                              pemeriksaan.status_pemeriksaan.slice(1);
                
                // Set warna badge berdasarkan status
                const badgeClass = pemeriksaan.status_pemeriksaan === 'terlaksana' ? 
                                 'bg-warning text-white' : 'bg-danger text-white';
                
                pemeriksaanTableBody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${pemeriksaan.pemeriksaan}</td>
                        <td>${formatDate(pemeriksaan.tanggal)}</td>
                        <td>${pemeriksaan.pemeriksa || '-'}</td>
                        <td>${pemeriksaan.kontak_pemeriksa || '-'}</td>
                        <td>${pemeriksaan.hasil_pemeriksaan || '-'}</td>
                        <td>${pemeriksaan.status_kesehatan || '-'}</td>
                        <td>
                            <span class="badge ${badgeClass}">
                                ${status}
                            </span>
                        </td>
                        <td>
                            <a href="/edit_riwayat_pemeriksaan/${pemeriksaan.id}" class="btn btn-warning btn-sm me-2 text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button onclick="deleteRiwayatPemeriksaan(${pemeriksaan.id})" class="btn btn-danger btn-sm text-white">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </td>
                    </tr>
                `;
            });
        } catch (error) {
            console.error('Error loading pemeriksaan data:', error);
        }
    }

    // Fungsi untuk menghapus riwayat pemeriksaan
    async function deleteRiwayatPemeriksaan(id) {
        try {
            const result = await Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data riwayat pemeriksaan akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            });

            if (result.isConfirmed) {
                await axios.delete(`http://127.0.0.1:8000/api/riwayat-pemeriksaan/${id}`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                });

                await Swal.fire(
                    'Terhapus!',
                    'Riwayat pemeriksaan berhasil dihapus.',
                    'success'
                );

                loadPemeriksaanData(kudaId);
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire(
                'Gagal!',
                'Terjadi kesalahan saat menghapus riwayat pemeriksaan.',
                'error'
            );
        }
    }

    // Update event listener untuk memuat data saat tab diklik
    document.addEventListener('DOMContentLoaded', () => {
        loadKudaDetail();
        loadPacuData(kudaId);
        loadPemeriksaanData(kudaId);
        
        // Load data when tabs are clicked
        document.getElementById('nav-about-tab').addEventListener('click', () => {
            loadPacuData(kudaId);
        });
        
        document.getElementById('nav-mission-tab').addEventListener('click', () => {
            loadPemeriksaanData(kudaId);
        });
    });
</script>

<!-- Single Product Start -->
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="border rounded" style="height: 400px; overflow: hidden;">
                    <img src="{{ asset('img/image.png') }}" class="img-fluid rounded w-100 h-100" alt="Image" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-6">
                <h4 class="fw-bold mb-3">Nama Kuda: <span id="namaKuda">Jack</span></h4>
                <h6 class="fw-bold mb-3">Kondisi: <span id="kondisi"></span></h6>
                <h6 class="fw-bold mb-3">Status Kesehatan: <span id="statusKesehatan">Sehat</span></h6>
                <p class="mb-4">Tanggal Lahir: <span id="tanggalLahir"></span></p>
                <p class="mb-4">Jenis Kelamin: <span id="jenisKelamin"></span></p>
                <p class="mb-4">Tinggi Badan: <span id="tinggiBadan"></span></p>
                <p class="mb-4">Berat Badan: <span id="beratBadan"></span></p>
                <p class="mb-4">Tanggal Masuk: <span id="tanggalMasuk"></span></p>
                <div class="row g-4 mb-0">
                    <div class="col-lg-5">
                        <a href="#"  id="editKudaLink" class="btn btn-warning border border-warning rounded-pill px-4 py-2 mb-4 text-white">
                            <i class="fas fa-edit me-2 text-white"></i> Edit Data Kuda
                        </a>
                    </div>
                    <div class="col-lg-5">
                        <a href="#" class="btn btn-danger border border-danger rounded-pill px-4 py-2 mb-4 text-white">
                            <i class="fas fa-trash-alt me-2 text-white"></i> Hapus Data Kuda
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <nav>
                <div class="nav nav-tabs mb-3">
                    <button class="nav-link active border-white border-bottom-0" type="button" role="tab"
                        id="nav-about-tab" data-bs-toggle="tab" data-bs-target="#nav-about"
                        aria-controls="nav-about" aria-selected="true">Pacu</button>
                    <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                        id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                        aria-controls="nav-mission" aria-selected="false">Pemeriksaan</button>
                </div>
            </nav>
            <div class="tab-content mb-5">
                <!-- Tab content for Pacu -->
                <div class="tab-pane active" id="nav-about" role="tabpanel" aria-labelledby="nav-about-tab">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('kuda_pacu.create') }}?kuda_id={{ $kudaId }}" class="btn btn-primary text-white">
                            <i class="fas fa-plus"></i> Tambah Riwayat Pacu
                        </a>
                    </div>
                    <div class="table-container">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Lokasi</th>
                                    <th>Nama Joki</th>
                                    <th>Kontak Joki</th>
                                    <th>Status Pacu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be dynamically inserted here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Tab content for Pemeriksaan -->
                <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('kuda_pemeriksaan.create') }}?kuda_id={{ $kudaId }}" class="btn btn-primary text-white">
                            <i class="fas fa-plus"></i> Tambah Riwayat Pemeriksaan
                        </a>
                    </div>
                    <div class="table-container">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Deskripsi</th>
                                    <th>Tanggal</th>
                                    <th>Pemeriksa</th>
                                    <th>Kontak Pemeriksa</th>
                                    <th>Deskripsi Pemeriksaan</th>
                                    <th>Status Kesehatan</th>
                                    <th>Status Pemeriksaan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be dynamically inserted here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Single Product End -->

<style>
    .img-container {
        height: 400px;
        overflow: hidden;
    }
    
    .img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Tambahan styling untuk responsivitas */
    @media (max-width: 768px) {
        .img-container {
            height: 300px;
        }
    }
</style>

@endsection