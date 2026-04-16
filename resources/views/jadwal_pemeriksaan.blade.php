@extends('layouts.app')

@section('content')

       <!-- Single Page Header start -->
       <div class="container-fluid page-header py-5">
            <h1 class="text-center text-white display-6">Jadwal Pemeriksaan</h1>
        </div>
        <!-- Single Page Header End -->
        
        <!-- Data Petugas Start-->
        <div class="container-fluid fruite py-5 mb-0">
            <div class="container py-5">
                <h1 class="mb-4">Jadwal Pemeriksaan</h1>
                <div class="row g-4 align-items-center mb-3">
                    <div class="col-lg-12">
                        <div class="row g-4 align-items-center">
                            <div class="col-xl-3">
                                <div class="input-group w-100 mx-auto d-flex">
                                    <input type="search" id="searchInput" class="form-control p-3" placeholder="Cari jadwal" aria-describedby="search-icon-1">
                                    <span id="search-icon-1" class="input-group-text p-3" style="cursor: pointer;">
                                        <i class="fa fa-search"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-xl-3 ms-auto">
                                <a href="{{ route('jadwal_pemeriksaan.create') }}" class="btn btn-primary w-100 p-3">
                                    <i class="fas fa-plus"></i> Tambah Jadwal
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="table-container">
                    <!-- Table will be inserted here by JavaScript -->
                </div>
            </div>
            </div>
        </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const token = localStorage.getItem('token');
const API_URL = 'http://127.0.0.1:8000';

// Tambahkan fungsi debounce untuk mengoptimalkan pencarian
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

async function init() {
    if (!token) {
        window.location.href = '/login';
        return;
    }

    // Verifikasi token terlebih dahulu
    const isValid = await verifyToken();
    if (isValid) {
        await loadJadwalPemeriksaan();
    }
}

async function verifyToken() {
    try {
        await axios.get(`${API_URL}/api/profile`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
            }
        });
        return true;
    } catch (error) {
        if (error.response?.status === 401) {
            localStorage.removeItem('token');
            window.location.href = '/login';
        }
        return false;
    }
}

async function loadJadwalPemeriksaan(search = '') {
    try {
        console.log('Loading jadwal pemeriksaan...');
        const response = await axios.get(`${API_URL}/api/jadwal-pemeriksaan`, {
            headers: {
                'Authorization': `Bearer ${token}`
            },
            params: { search }
        });
        
        const tableContainer = document.querySelector('.table-container');
        
        if (!response.data.data || response.data.data.length === 0) {
            tableContainer.innerHTML = `
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    ${search ? `Tidak ditemukan jadwal pemeriksaan untuk kuda "${search}".` : 'Belum ada jadwal pemeriksaan.'} 
                    <a href="{{ route('jadwal_pemeriksaan.create') }}" class="alert-link">Tambah Jadwal Pemeriksaan</a>
                </div>
            `;
            return;
        }

        let tableHTML = `
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kuda</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Pemeriksaan</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
        `;

        response.data.data.forEach((jadwal, index) => {
            const isPastSchedule = new Date(`${jadwal.tanggal} ${jadwal.jam}`) < new Date();
            
            
            // Checkbox disabled jika jadwal sudah lewat
            const checkboxDisabled = isPastSchedule ? 'disabled' : '';

            tableHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${jadwal.kuda.nama_kuda}</td>
                    <td>${formatDate(jadwal.tanggal)}</td>
                    <td>${jadwal.jam}</td>
                    <td>${jadwal.pemeriksaan}</td>
                    <td>${jadwal.catatan || '-'}</td>
                    <td>
                        <a href="/tambah_riwayat_pemeriksaan/${jadwal.id}" class="btn btn-success btn-sm text-white mb-1">
                            <i class="fas fa-plus"></i> Riwayat Pemeriksan
                        </a>
                        <button onclick="window.location.href='/edit_jadwal_pemeriksaan/${jadwal.id}'" class="btn btn-warning btn-sm text-white mb-1">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button onclick="deleteJadwal(${jadwal.id})" class="btn btn-danger btn-sm text-white mb-1">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
            `;
        });

        tableHTML += `
                </tbody>
            </table>
        `;

        tableContainer.innerHTML = tableHTML;

    } catch (error) {
        console.error('Error:', error);
        const tableContainer = document.querySelector('.table-container');
        tableContainer.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Terjadi kesalahan saat memuat data
            </div>
        `;
    }
}

function formatDate(dateString) {
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

async function deleteJadwal(id) {
    try {
        const result = await Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data jadwal pemeriksaan akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        });

        if (result.isConfirmed) {
            await axios.delete(`${API_URL}/api/jadwal-pemeriksaan/${id}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            await Swal.fire(
                'Terhapus!',
                'Jadwal pemeriksaan berhasil dihapus.',
                'success'
            );

            loadJadwalPemeriksaan();
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal menghapus jadwal pemeriksaan'
        });
    }
}

// Tambahkan fungsi saveToRiwayat
async function saveToRiwayat(jadwalId) {
    try {
        const result = await Swal.fire({
            title: 'Simpan ke Riwayat',
            text: 'Pilih status pemeriksaan:',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Terlaksana',
            cancelButtonText: 'Tidak Terlaksana',
            showCloseButton: true,
            reverseButtons: true
        });

        let status;
        if (result.isConfirmed) {
            status = 'terlaksana';
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            status = 'tidak terlaksana';
        } else {
            return; // User clicked close button
        }

        // Simpan ke riwayat
        const response = await axios.post(`${API_URL}/api/riwayat-pemeriksaan`, {
            jadwal_id: jadwalId,
            status: status
        }, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.data.status === 'success') {
            // Hapus jadwal setelah disimpan ke riwayat
            await axios.delete(`${API_URL}/api/jadwal-pemeriksaan/${jadwalId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Jadwal pemeriksaan berhasil disimpan ke riwayat',
                timer: 1500,
                showConfirmButton: false
            });

            // Reload tabel
            loadJadwalPemeriksaan();
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || 'Gagal menyimpan ke riwayat pemeriksaan'
        });
    }
}

// Tambahkan fungsi untuk handle checkbox
function toggleAllCheckboxes() {
    const mainCheckbox = document.getElementById('selectAll');
    const checkboxes = document.getElementsByClassName('jadwal-checkbox');
    Array.from(checkboxes).forEach(checkbox => {
        if (!checkbox.disabled) {
            checkbox.checked = mainCheckbox.checked;
        }
    });
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    init();
    
    const searchInput = document.querySelector('#searchInput');
    const searchButton = document.querySelector('#search-icon-1');
    
    if (searchInput && searchButton) {
        const performSearch = () => {
            const searchTerm = searchInput.value.trim();
            loadJadwalPemeriksaan(searchTerm);
        };

        searchInput.addEventListener('input', debounce(performSearch, 500));
        searchButton.addEventListener('click', performSearch);
    }
});
</script>

<style>
.alert {
    margin-top: 20px;
    padding: 15px;
    border-radius: 8px;
}

.alert-link {
    text-decoration: none;
    font-weight: bold;
}

.alert-link:hover {
    text-decoration: underline;
}
</style>
@endpush