@extends('layouts.app')

@section('content')
<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Data Kuda</h1>
</div>
        <!-- Single Page Header End -->
<div class="container-fluid py-5">
    <div class="container">
        <!-- Search dan Filter -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="search" id="searchInput" class="form-control p-3" placeholder="Cari nama kuda..." aria-describedby="search-icon">
                    <span id="search-icon" class="input-group-text p-3" style="cursor: pointer;">
                        <i class="fa fa-search"></i>
                    </span>
                </div>
            </div>
            <div class="col-md-3">
                <select id="statusKudaFilter" class="form-select p-3">
                    <option value="">Semua Kondisi Kuda</option>
                    <option value="hidup">Hidup</option>
                    <option value="meninggal">Meninggal</option>
                    <option value="hilang">Hilang</option>
                    <option value="dipindahkan">Dipindahkan</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="statusKesehatanFilter" class="form-select p-3">
                    <option value="">Semua Status Kesehatan</option>
                    <option value="sehat">Sehat</option>
                    <option value="butuh perawatan">Butuh Perawatan</option>
                </select>
            </div>
            <div class="col-md-2">
                <a href="{{ route('kuda.create') }}" class="btn btn-primary w-100 p-3">
                    <i class="fas fa-plus"></i> Tambah Kuda
                </a>
            </div>
        </div>

        <div class="row g-3 mt-4">
            <!-- Data kuda akan dimuat di sini -->
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    const token = localStorage.getItem('token');
    const API_URL = 'http://127.0.0.1:8000';
    
    // Tambahkan fungsi init
    async function init() {
        if (!token) {
            window.location.href = '/login';
            return;
        }

        try {
            // Verifikasi token
            await axios.get(`${API_URL}/api/profile`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                }
            });
            
            // Load data awal
            await loadKudaData();
        } catch (error) {
            if (error.response?.status === 401) {
                localStorage.removeItem('token');
                window.location.href = '/login';
            }
        }
    }

    // Tambahkan fungsi debounce
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    async function loadKudaData(filters = {}) {
        try {
            // Buat URL dengan query parameters
            let url = new URL(`${API_URL}/api/kuda`);
            Object.keys(filters).forEach(key => {
                if (filters[key]) {
                    url.searchParams.append(key, filters[key]);
                }
            });

            const response = await axios.get(url.toString(), {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                }
            });

            const kudaContainer = document.querySelector('.row.g-3.mt-4');
            kudaContainer.innerHTML = '';

            if (!response.data || response.data.length === 0) {
                kudaContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>
                            ${filters.search ? 'Tidak ditemukan kuda dengan kata kunci tersebut.' : 'Belum ada data kuda.'} 
                            <a href="{{ route('kuda.create') }}" class="alert-link">Tambah kuda baru</a>
                        </div>
                    </div>
                `;
                return;
            }

            // Render kuda seperti sebelumnya
            response.data.forEach(kuda => {
                // Fungsi untuk memformat status
                const formatStatus = (status) => {
                    return status.charAt(0).toUpperCase() + status.slice(1);
                };

                // Fungsi untuk memformat tanggal
                const formatDate = (dateString) => {
                    const options = { day: 'numeric', month: 'long', year: 'numeric' };
                    return new Date(dateString).toLocaleDateString('id-ID', options);
                };

                kudaContainer.innerHTML += `
                    <div class="col-md-4 col-lg-4 mb-5">
                        <div class="rounded position-relative fruite-item">
                            <div class="fruite-img">
                                <img src="${kuda.foto ? `${API_URL}/storage/${kuda.foto}` : 'img/image.png'}" class="img-fluid w-100 rounded-top" alt="">
                            </div>
                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">
                                ${formatStatus(kuda.status_kuda)}
                            </div>
                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                <h4>${kuda.nama_kuda}</h4>
                                <p style="margin-bottom: 0;">Tanggal Lahir: ${formatDate(kuda.tanggal_lahir)}</p>
                                <p style="margin-bottom: 1;">Jenis Kelamin: ${kuda.jenis_kelamin}</p>
                                <div class="d-flex justify-content-between flex-lg-wrap">
                                    <p class="text-dark fs-5 fw-bold mb-0">Status Kesehatan: ${formatStatus(kuda.status_kesehatan)}</p>
                                    <a href="/kuda_detail/${kuda.id}" class="btn border border-secondary rounded-pill px-3 text-primary">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
        } catch (error) {
            console.error('Error:', error);
            const kudaContainer = document.querySelector('.row.g-3.mt-4');
            
            if (error.response?.status === 401) {
                localStorage.removeItem('token');
                window.location.href = '/login';
                return;
            }
            
            kudaContainer.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-danger text-center">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Terjadi kesalahan saat memuat data: ${error.response?.data?.message || 'Unknown error'}
                    </div>
                </div>
            `;
        }
    }

    // Event listeners untuk search dan filter
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('#searchInput');
        const searchButton = document.querySelector('#search-icon');
        const statusKudaFilter = document.querySelector('#statusKudaFilter');
        const statusKesehatanFilter = document.querySelector('#statusKesehatanFilter');

        const applyFilters = () => {
            const filters = {
                search: searchInput.value.trim(),
                status_kuda: statusKudaFilter.value,
                status_kesehatan: statusKesehatanFilter.value
            };
            loadKudaData(filters);
        };

        // Debounce search
        const debouncedSearch = debounce(() => {
            applyFilters();
        }, 500);

        // Event listeners
        searchInput.addEventListener('input', debouncedSearch);
        searchButton.addEventListener('click', applyFilters);
        statusKudaFilter.addEventListener('change', applyFilters);
        statusKesehatanFilter.addEventListener('change', applyFilters);

        // Search on Enter
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyFilters();
            }
        });

        // Panggil init setelah DOM loaded
        init();
    });

    // Hapus pemanggilan init di luar event listener
</script>

<style>
    .fruite-item {
        background-color: #fff;
        transition: all 0.3s;
    }
    
    .fruite-item:hover {
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    
    .fruite-img {
        height: 200px;
        overflow: hidden;
    }
    
    .fruite-img img {
        height: 100%;
        object-fit: cover;
    }
</style>
@endsection