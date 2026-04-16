@extends('layouts.app')

@section('content')    
        <!-- Single Page Header start -->
        <div class="container-fluid page-header py-5">
            <h1 class="text-center text-white display-6">Jadwal Pacu</h1>
        </div>
        <!-- Single Page Header End -->
        
        <!-- Data Petugas Start-->
        <div class="container-fluid fruite py-5 mb-0">
            <div class="container py-5">
                <h1 class="mb-4">Jadwal Pacu</h1>
                <div class="row g-4 align-items-center mb-3">
                    <div class="col-lg-12">
                        <div class="row g-4 align-items-center">
                            <div class="col-xl-3">
                                <div class="input-group w-100 mx-auto d-flex">
                                    <input type="search" id="searchInput" class="form-control p-3" placeholder="Cari jadwal pacu" aria-describedby="search-icon-1">
                                    <span id="search-icon-1" class="input-group-text p-3" style="cursor: pointer;">
                                        <i class="fa fa-search"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-xl-3 ms-auto">
                                <a href="{{ route('jadwal_pacu.create') }}" class="btn btn-primary w-100 p-3">
                                    <i class="fas fa-plus"></i> Tambah Jadwal
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="table-container">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th> </th>
                            <th>Nama Kuda</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Lokasi</th>
                            <th>Joki</th>
                            <th>Kontak Joki</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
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

// Fungsi debounce yang benar
function debounce(func, delay) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), delay);
    };
}

async function init() {
    if (!token) {
        window.location.href = '/login';
        return;
    }

    const isValid = await verifyToken();
    if (isValid) {
        await loadJadwalPacu();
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

// Modifikasi fungsi loadJadwalPacu
async function loadJadwalPacu(search = '') {
    try {
        // Log untuk debugging
        console.log('Searching with term:', search);
        
        const response = await axios.get(`${API_URL}/api/jadwal_pacu`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            },
            params: {
                search: search
            }
        });

        // Log response untuk debugging
        console.log('Response:', response.data);

        const tableContainer = document.querySelector('.table-container');
        
        if (!response.data.data || response.data.data.length === 0) {
            tableContainer.innerHTML = `
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    ${search ? `Tidak ditemukan jadwal pacu dengan nama kuda "${search}".` : 'Belum ada jadwal pacu.'} 
                    <a href="{{ route('jadwal_pacu.create') }}" class="alert-link">Tambah Jadwal Pacu</a>
                </div>
            `;
            return;
        }

        // Jika ada data, tampilkan tabel
        let tableHTML = `
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kuda</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Lokasi</th>
                        <th>Joki</th>
                        <th>Kontak Joki</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
        `;

        const formatDate = (dateString) => {
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        };

        response.data.data.forEach((jadwal, index) => {
            // Check if date has passed
            const isPastDate = new Date(jadwal.tanggal) < new Date();
            
            tableHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${jadwal.kuda.nama_kuda}</td>
                    <td>${formatDate(jadwal.tanggal)}</td>
                    <td>${jadwal.waktu_mulai} - ${jadwal.waktu_selesai}</td>
                    <td>${jadwal.lokasi}</td>
                    <td>${jadwal.nama_joki}</td>
                    <td>${jadwal.kontak_joki}</td>
                    <td>
                        <a href="/tambah_riwayat_pacu?jadwal_id=${jadwal.id}" class="btn btn-success btn-sm me-2">
                            <i class="fas fa-plus"></i> Simpan ke Riwayat
                        </a>
                        <a href="/edit_jadwal_pacu/${jadwal.id}" class="btn btn-warning btn-sm me-2 text-white">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button onclick="deleteJadwal(${jadwal.id})" class="btn btn-danger btn-sm text-white">
                            <i class="fas fa-trash-alt"></i> Hapus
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
        
        if (error.response?.status === 401) {
            Swal.fire({
                icon: 'error',
                title: 'Sesi Berakhir',
                text: 'Silakan login kembali',
                confirmButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/login';
                }
            });
            return;
        }
        
        tableContainer.innerHTML = `
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-circle me-2"></i>
                Terjadi kesalahan saat memuat data: ${error.response?.data?.message || 'Unknown error'}
            </div>
        `;
    }
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    init();
    
    const searchInput = document.querySelector('#searchInput');
    const searchButton = document.querySelector('#search-icon-1');
    
    if (searchInput && searchButton) {
        const performSearch = () => {
            const searchTerm = searchInput.value.trim();
            loadJadwalPacu(searchTerm);
        };

        searchInput.addEventListener('input', debounce(performSearch, 500));
        searchButton.addEventListener('click', performSearch);
    }

    // Panggil checkPastSchedules setelah tabel dimuat
    loadJadwalPacu().then(() => {
        checkPastSchedules();
    });
});

// Tambahkan fungsi deleteJadwal
async function deleteJadwal(id) {
    try {
        // Tampilkan konfirmasi terlebih dahulu
        const result = await Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Jadwal pacu yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        });

        // Jika user mengkonfirmasi
        if (result.isConfirmed) {
            // Kirim request delete ke API
            const response = await axios.delete(`${API_URL}/api/jadwal_pacu/${id}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            // Tampilkan pesan sukses
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Jadwal pacu berhasil dihapus',
                showConfirmButton: false,
                timer: 1500
            });

            // Reload data jadwal
            await loadJadwalPacu(document.querySelector('#searchInput').value.trim());

        }
    } catch (error) {
        console.error('Error:', error);
        
        // Tampilkan pesan error
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || 'Gagal menghapus jadwal pacu',
            confirmButtonColor: '#3085d6'
        });

        // Jika error unauthorized, redirect ke login
        if (error.response?.status === 401) {
            localStorage.removeItem('token');
            window.location.href = '/login';
        }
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

// Fungsi untuk menyimpan ke riwayat
async function saveToRiwayat(jadwalId) {
    try {
        const response = await axios.post(`${API_URL}/api/riwayat_pacu`, {
            jadwal_id: jadwalId,
            status: 'terlaksana'
        }, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.data.status === 'success') {
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Riwayat pacu berhasil tersimpan'
            });
            
            // Delete the jadwal after saving to riwayat
            await axios.delete(`${API_URL}/api/jadwal_pacu/${jadwalId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            // Reload the table
            loadJadwalPacu();
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || 'Gagal menyimpan riwayat pacu'
        });
    }
}

// Tambahkan fungsi untuk mengecek jadwal yang sudah lewat
async function checkPastSchedules() {
    const today = new Date();
    const checkboxes = document.getElementsByClassName('jadwal-checkbox');
    
    Array.from(checkboxes).forEach(async checkbox => {
        const row = checkbox.closest('tr');
        const dateCell = row.cells[2];
        const scheduleDate = new Date(dateCell.textContent);
        
        if (scheduleDate < today && !checkbox.checked) {
            // Save to riwayat with status tidak terlaksana
            try {
                await axios.post(`${API_URL}/api/riwayat_pacu`, {
                    jadwal_id: checkbox.value,
                    status: 'tidak terlaksana'
                }, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    }
                });

                // Delete the jadwal
                await axios.delete(`${API_URL}/api/jadwal_pacu/${checkbox.value}`, {
                    headers: {
                        'Authorization': `Bearer ${token}`
                    }
                });
            } catch (error) {
                console.error('Error handling past schedule:', error);
            }
        }
    });
}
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