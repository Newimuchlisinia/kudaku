@extends('layouts.app')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Tambahkan konstanta API_URL di awal script
    const API_URL = 'http://127.0.0.1:8000';
    const token = localStorage.getItem('token');

    document.addEventListener('DOMContentLoaded', async () => {
        if (!token) {
            alert('Anda belum login. Silakan login terlebih dahulu.');
            window.location.href = '/login';
            return;
        }

        try {
            const response = await axios.get(`${API_URL}/api/profile`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                },
            });

            if (response.status === 200) {
                const user = response.data.data;
                document.getElementById('userData').innerText = `Selamat Datang Kembali, ${user.nama}!`;
                document.getElementById('userPeternakan').innerText = `${user.nama_peternakan}`;
                document.getElementById('userAlamat').innerText = `${user.alamat_peternakan}`;
            } else {
                alert('Gagal memuat data pengguna. Silakan login ulang.');
                localStorage.clear();
                window.location.href = '/login';
            }
        } catch (error) {
            console.error('Error:', error.response?.data || error.message);
            alert('Terjadi kesalahan saat memuat data pengguna.');
        }

        // Set tanggal hari ini sebagai default
        const today = new Date();
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const formattedToday = today.toLocaleDateString('id-ID', options);
        document.querySelector('.day-label h3').innerText = formattedToday;

        // Load jadwal untuk hari ini
        const formattedDateForApi = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
        await loadEvents(formattedDateForApi);
    });

    // Fungsi untuk memuat jadwal pacu dan pemeriksaan
    async function loadEvents(date) {
        try {
            // Ambil jadwal pacu
            const pacuResponse = await axios.get(`${API_URL}/api/jadwal_pacu/by-date/${date}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                }
            });

            // Ambil jadwal pemeriksaan
            const periksaResponse = await axios.get(`${API_URL}/api/jadwal-pemeriksaan/by-date/${date}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                }
            });

            // Update tampilan events
            let eventsHTML = '<div class="events-section mb-4">';
            
            // Jadwal Pacu dengan tombol tambah
            eventsHTML += `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Jadwal Pacu</h5>
                    <a href="{{ route('jadwal_pacu.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Tambah Jadwal
                    </a>
                </div>`;
            
            if (pacuResponse.data.data && pacuResponse.data.data.length > 0) {
                pacuResponse.data.data.forEach(jadwal => {
                    eventsHTML += `
                        <div class="event-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p><strong>${jadwal.kuda.nama_kuda}</strong></p>
                                    <p>${jadwal.waktu_mulai}–${jadwal.waktu_selesai} | ${jadwal.nama_joki} (${jadwal.kontak_joki})</p>
                                    <p class="text-muted small">Lokasi: ${jadwal.lokasi}</p>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                eventsHTML += '<p class="text-center text-muted">Tidak ada jadwal pacu</p>';
            }

            // Jadwal Pemeriksaan dengan tombol tambah
            eventsHTML += `
                <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
                    <h5 class="mb-0">Jadwal Pemeriksaan</h5>
                    <a href="{{ route('jadwal_pemeriksaan.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Tambah Jadwal
                    </a>
                </div>`;
            
            if (periksaResponse.data.data && periksaResponse.data.data.length > 0) {
                periksaResponse.data.data.forEach(jadwal => {
                    eventsHTML += `
                        <div class="event-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p><strong>${jadwal.kuda.nama_kuda}</strong></p>
                                    <p>${jadwal.jam} | ${jadwal.pemeriksaan}</p>
                                    <p class="text-muted small">${jadwal.catatan || '-'}</p>
                                </div>
                            </div>
                        </div>
                    `;
                });
            } else {
                eventsHTML += '<p class="text-center text-muted">Tidak ada jadwal pemeriksaan</p>';
            }

            eventsHTML += '</div>';

            // Update konten
            document.querySelector('.events').innerHTML = `
                <div class="day-label">
                    <h3>${new Date(date).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</h3>
                </div>
                ${eventsHTML}
            `;

        } catch (error) {
            console.error('Error:', error);
            document.querySelector('.events').innerHTML = `
                <div class="alert alert-danger">
                    Gagal memuat jadwal: ${error.response?.data?.message || 'Terjadi kesalahan'}
                </div>
            `;
        }
    }

    // Update fungsi selectDate yang sudah ada
    window.selectDate = async function(day, month, year) {
        // Hapus kelas selected dari semua tanggal
        document.querySelectorAll('.day-number').forEach(el => {
            el.classList.remove('selected');
        });

        // Tambahkan kelas selected ke tanggal yang diklik
        event.target.classList.add('selected');

        // Format tanggal untuk API
        const formattedDateForApi = `${year}-${month.toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
        
        // Load events untuk tanggal yang dipilih
        await loadEvents(formattedDateForApi);
    };
</script>

<style>
/* Tambahkan CSS untuk tanggal yang dipilih */
.day-number {
    cursor: pointer;
    transition: all 0.3s ease;
}

.day-number:hover {
    background-color: #f0f0f0;
}

.day-number.selected {
    background-color: #0d6efd;
    color: white;
    border-radius: 50%;
}

.day-number.today {
    background-color: #198754;
    color: white;
    border-radius: 50%;
}

.event-item {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

.event-item:last-child {
    border-bottom: none;
}

.events-section {
    border-bottom: 1px solid #eee;
    padding-bottom: 1rem;
}

.events-section:last-child {
    border-bottom: none;
}
</style>

<!-- Session Message -->
@if (session('status'))
    <div class="alert alert-success" role="alert">
        {{ session('status') }}
    </div>
@endif

<!-- Hero Start -->
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-md-12 col-lg-7">
                <h4 class="mb-3 text-secondary"id="userData">Loading ...</h4>
                <h1 class="mb-5 display-3 text-primary" id="userPeternakan">Loading ...</h1>
                <h5 class="me-3">
                    <i class="fas fa-map-marker-alt me-2 text-secondary"></i>
                    <a href="#" class="text-secondary" id="userAlamat" >Loading ...</a>
                </h5>
            </div>
            <div class="col-md-12 col-lg-5">
                <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active rounded">
                            <img src="img/kuda.jpeg" class="img-fluid w-100 h-100 bg-secondary rounded" alt="First slide">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Features Section Start -->
<div class="container-fluid featurs py-5">
    <div class="container py-5">
        <div class="row g-4">
            <h2 class="text-primary text-center mb-4">Data Peternakan</h2>
            <!-- Feature Items -->
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('kuda') }}" class="featurs-item text-center rounded bg-light p-4 d-block">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-horse fa-3x text-white"></i>
                    </div>
                    <h5>Kuda</h5>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('jadwal_pacu') }}" class="featurs-item text-center rounded bg-light p-4 d-block">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-hat-cowboy fa-3x text-white"></i>
                    </div>
                    <h5>Jadwal Pacu</h5>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('jadwal_pemeriksaan') }}" class="featurs-item text-center rounded bg-light p-4 d-block">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                    <i class="fas fa-bell fa-3x text-white"></i>
                    </div>
                    <h5>Jadwal Pemeriksaan</h5>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('petugas') }}" class="featurs-item text-center rounded bg-light p-4 d-block">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-user fa-3x text-white"></i>
                    </div>
                    <h5>Petugas</h5>
                </a>
            </div>   
        </div>
    </div>
</div>
<!-- Features Section End -->
<div id="userData"></div>
<div class="container">
    <div class="row">
        <div class="col-md-6"> <!-- Kolom untuk kalender -->
            <div class="calendar">
                <div class="calendar-header">
                    <a href="{{ route('home', ['month' => $month - 1, 'year' => $year]) }}" class="nav">&lt;</a>
                    <h2>{{ date('F', mktime(0, 0, 0, $month, 10)) }} {{ $year }}</h2>
                    <a href="{{ route('home', ['month' => $month + 1, 'year' => $year]) }}" class="nav">&gt;</a>
                </div>
                <div class="calendar-body">
                    <!-- Nama hari -->
                    <div class="day-name">S</div>
                    <div class="day-name">M</div>
                    <div class="day-name">T</div>
                    <div class="day-name">W</div>
                    <div class="day-name">T</div>
                    <div class="day-name">F</div>
                    <div class="day-name">S</div>

                    <!-- Mengisi hari kosong sebelum tanggal 1 -->
                    @for ($i = 0; $i < $firstDayOfMonth; $i++)
                        <div class="day-number"></div>
                    @endfor

                    <!-- Menampilkan tanggal dalam bulan -->
                    @for ($day = 1; $day <= $daysInMonth; $day++)
                        <div class="day-number {{ $day == date('j') && $month == date('n') && $year == date('Y') ? 'today' : '' }}"
                             onclick="selectDate({{ $day }}, {{ $month }}, {{ $year }})">
                            {{ $day }}
                        </div>
                    @endfor

                    <!-- Mengisi hari kosong setelah akhir bulan -->
                    @for ($i = 0; $i < (42 - ($daysInMonth + $firstDayOfMonth)); $i++)
                        <div class="day-number"></div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Event Section -->
        <div class="col-md-4">
            <div class="events">
                <div class="day-label"> 
                    <h3></h3>
                </div>
                <!-- Events content will be dynamically inserted here by JavaScript -->
            </div>
        </div>
    </div>
</div>


@endsection
