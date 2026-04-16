@extends('layouts.app')

@section('content')
        <!-- Single Page Header start -->
        <div class="container-fluid page-header py-5">
            <h1 class="text-center text-white display-6">Data Petugas</h1>
        </div>
        <!-- Single Page Header End -->
        
        <!-- Data Petugas Start-->
        <div class="container-fluid fruite py-5">
            <div class="container py-5">
                <h1 class="mb-4">Data Petugas</h1>
                <div class="row g-4 align-items-center">
                    <div class="col-lg-12">
                        <div class="row g-4 align-items-center">
                            <div class="col-xl-3">
                                <div class="input-group w-100 mx-auto d-flex">
                                    <input type="search" id="searchInput" class="form-control p-3" placeholder="Cari petugas" aria-describedby="search-icon-1">
                                    <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <select class="form-select p-3" id="statusFilter">
                                    <option value="semua">Semua Status</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="tidak-aktif">Tidak Aktif</option>
                                </select>
                            </div>
                            <div class="col-xl-3 ms-auto">
                                <a href="{{ route('petugas.create') }}" class="btn btn-primary text-white w-100">
                                <i class="fas fa-plus"></i>Tambah Petugas</a>
                            </div> 
                        </div>
                    </div>
                </div>
        
                <!-- Section untuk kotak item -->
                <div class="row g-3 mt-4 justify-content-start" id="petugasContainer">
                    <!-- Data petugas akan di-render disini -->
                </div>
            </div>
        </div>
        <!-- Fruits Shop End-->  
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', async function() {
    // Cek apakah user sudah login
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = '/login'; // Redirect ke halaman login jika tidak ada token
        return;
    }

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const petugasContainer = document.getElementById('petugasContainer');
    
    let allPetugas = [];

    async function loadPetugas() {
        try {
            const response = await axios.get('http://127.0.0.1:8000/api/petugas', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });

            if (response.data.success) {
                allPetugas = response.data.data.map(petugas => ({
                    ...petugas,
                    status: petugas.tanggal_keluar_kerja ? 'tidak-aktif' : 'aktif'
                }));
                renderPetugas(allPetugas);
            }
        } catch (error) {
            console.error('Error:', error);
            if (error.response?.status === 401) {
                // Token tidak valid atau expired
                localStorage.removeItem('token');
                window.location.href = '/login';
                return;
            }
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: error.response?.data?.message || 'Gagal memuat data petugas'
            });
        }
    }

    function renderPetugas(petugasData) {
        if (petugasData.length === 0) {
            petugasContainer.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada data petugas.
                        <a href="{{ route('petugas.create') }}" class="alert-link">Tambah Data Petugas</a>
                    </div>
                </div>
            `;
            return;
        }

        function formatDate(dateString) {
            const options = { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        petugasContainer.innerHTML = petugasData.map(petugas => `
            <div class="col-md-4 col-lg-4 mb-5 petugas-card">
                <div class="rounded position-relative" style="border: 1px solid #DEAC80;">
                    <div class="text-white ${petugas.status === 'aktif' ? 'bg-secondary' : 'bg-danger'} px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">
                        ${petugas.status === 'aktif' ? 'Aktif' : 'Tidak Aktif'}
                    </div>
                    <div class="position-absolute" style="top: 10px; right: 10px; z-index: 1;">
                        <a href="/edit_petugas/${petugas.id}" class="btn btn-warning btn-sm text-white">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-danger btn-sm ms-1" onclick="deletePetugas(${petugas.id})">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-center align-items-center" style="height: 250px;">
                        ${petugas.foto 
                            ? `<img src="http://127.0.0.1:8000/storage/${petugas.foto}" alt="${petugas.nama_petugas}" 
                                 style="max-height: 100%; max-width: 100%; object-fit: cover;"
                                 onerror="this.onerror=null; this.src='{{ asset('img/avatar.jpg') }}'">`
                            : `<i class="bi bi-person-fill d-flex justify-content-center align-items-center" 
                                 style="font-size: 8.6rem; color: #6c757d;"></i>`
                        }
                    </div>
                    <div class="p-4 rounded-bottom">
                        <h4>${petugas.nama_petugas}</h4>
                        <p style="margin-bottom: 0;">Tanggal lahir : ${formatDate(petugas.tanggal_lahir)}</p>
                        <p style="margin-bottom: 0;">Jenis kelamin : ${petugas.jenis_kelamin}</p>
                        <p style="margin-bottom: 0;">Kontak : ${petugas.kontak}</p>
                        <p style="margin-bottom: 0;">Alamat : ${petugas.alamat}</p>
                        <p>Tanggal masuk : ${formatDate(petugas.tanggal_masuk_kerja)}</p>
                    </div>
                </div>
            </div>
        `).join('');
    }

    // Fungsi untuk menghapus petugas
    async function deletePetugas(id) {
        try {
            const result = await Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data petugas akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            });

            if (result.isConfirmed) {
                const response = await axios.delete(`http://127.0.0.1:8000/api/petugas/${id}`, {
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`
                    }
                });

                if (response.data.success) {
                    await Swal.fire(
                        'Terhapus!',
                        'Data petugas berhasil dihapus.',
                        'success'
                    );
                    loadPetugas(); // Reload data
                }
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal menghapus data petugas'
            });
        }
    }

    // Filter function
    function filterPetugas() {
        const searchTerm = searchInput.value.toLowerCase();
        const statusTerm = statusFilter.value;

        const filteredPetugas = allPetugas.filter(petugas => {
            const matchSearch = petugas.nama_petugas.toLowerCase().includes(searchTerm);
            const matchStatus = statusTerm === 'semua' || petugas.status === statusTerm;
            return matchSearch && matchStatus;
        });

        renderPetugas(filteredPetugas);
    }

    // Event listeners
    searchInput.addEventListener('input', filterPetugas);
    statusFilter.addEventListener('change', filterPetugas);

    // Make deletePetugas available globally
    window.deletePetugas = deletePetugas;

    // Load initial data
    await loadPetugas();
});
</script>