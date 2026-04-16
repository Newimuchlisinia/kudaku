@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Tambah Riwayat Pacu</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formRiwayatPacu">
                            @csrf
                            <!-- Pilih Kuda -->
                            <div class="mb-3">
                                <label for="kuda_id" class="form-label">Nama Kuda</label>
                                <input type="text" class="form-control" id="nama_kuda" readonly>
                                <input type="hidden" id="kuda_id" name="kuda_id">
                            </div>

                        

                            <!-- Tanggal -->
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            </div>

                            <!-- Waktu Mulai -->
                            <div class="mb-3">
                                <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                                <input type="time" class="form-control" id="waktu_mulai" name="waktu_mulai" required>
                            </div>

                            <!-- Waktu Selesai -->
                            <div class="mb-3">
                                <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                                <input type="time" class="form-control" id="waktu_selesai" name="waktu_selesai" required>
                            </div>

                            <!-- Lokasi -->
                            <div class="mb-3">
                                <label for="lokasi" class="form-label">Lokasi</label>
                                <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                            </div>

                            <!-- Nama Joki -->
                            <div class="mb-3">
                                <label for="nama_joki" class="form-label">Nama Joki</label>
                                <input type="text" class="form-control" id="nama_joki" name="nama_joki" required>
                            </div>

                            <!-- Kontak Joki -->
                            <div class="mb-3">
                                <label for="kontak_joki" class="form-label">Kontak Joki</label>
                                <input type="text" class="form-control" id="kontak_joki" name="kontak_joki" required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status Pacu</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="" disabled selected>Pilih Status</option>
                                    <option value="terlaksana">Terlaksana</option>
                                    <option value="tidak terlaksana">Tidak Terlaksana</option>
                                </select>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>Simpan Riwayat
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const API_URL = 'http://127.0.0.1:8000';
const token = localStorage.getItem('token');
if (!token) {
    window.location.href = '/login';
}

// Ambil jadwal_id dari URL
const urlParams = new URLSearchParams(window.location.search);
const jadwalId = urlParams.get('jadwal_id');

async function loadJadwalData() {
    try {
        if (!jadwalId) {
            throw new Error('ID Jadwal tidak ditemukan');
        }

        // Get jadwal data
        const response = await axios.get(`${API_URL}/api/jadwal_pacu/${jadwalId}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        // Get peternak profile
        const profileResponse = await axios.get(`${API_URL}/api/profile`, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        const jadwal = response.data.data;
        const peternakId = profileResponse.data.data.id;

        // Set form values
        document.getElementById('kuda_id').value = jadwal.kuda_id;
        document.getElementById('nama_kuda').value = jadwal.kuda.nama_kuda;
        document.getElementById('tanggal').value = jadwal.tanggal;
        document.getElementById('waktu_mulai').value = jadwal.waktu_mulai.substring(0, 5);
        document.getElementById('waktu_selesai').value = jadwal.waktu_selesai.substring(0, 5);
        document.getElementById('lokasi').value = jadwal.lokasi;
        document.getElementById('nama_joki').value = jadwal.nama_joki;
        document.getElementById('kontak_joki').value = jadwal.kontak_joki;

        // Add hidden peternak_id
        const peternakInput = document.createElement('input');
        peternakInput.type = 'hidden';
        peternakInput.id = 'peternak_id';
        peternakInput.name = 'peternak_id';
        peternakInput.value = peternakId;
        document.getElementById('formRiwayatPacu').appendChild(peternakInput);

    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || error.message || 'Gagal memuat data jadwal'
        }).then(() => {
            window.location.href = '/jadwal_pacu';
        });
    }
}

// Handle form submit
document.getElementById('formRiwayatPacu').addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const formData = new FormData(this);
        
        // Format waktu ke H:i
        const waktuMulai = formData.get('waktu_mulai').substring(0, 5);  // Ambil hanya HH:mm
        const waktuSelesai = formData.get('waktu_selesai').substring(0, 5);  // Ambil hanya HH:mm
        
        const data = {
            jadwal_id: jadwalId,
            peternak_id: formData.get('peternak_id'),
            kuda_id: formData.get('kuda_id'),
            status: formData.get('status'),
            tanggal: formData.get('tanggal'),
            waktu_mulai: waktuMulai,
            waktu_selesai: waktuSelesai,
            lokasi: formData.get('lokasi'),
            nama_joki: formData.get('nama_joki'),
            kontak_joki: formData.get('kontak_joki')
        };

        console.log('Data yang dikirim:', data); // Untuk debugging

        // Save riwayat
        const response = await axios.post(`${API_URL}/api/riwayat_pacu`, data, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        });

        if (response.data.status === 'success') {
            // Delete jadwal
            await axios.delete(`${API_URL}/api/jadwal_pacu/${jadwalId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });

            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Riwayat pacu berhasil disimpan'
            });
            
            window.location.href = '/jadwal_pacu';
        }
    } catch (error) {
        console.error('Error:', error);
        console.log('Validation errors:', error.response?.data?.errors); // Untuk debugging
        
        // Tampilkan pesan error yang lebih spesifik
        const errorMessage = error.response?.data?.message 
            || Object.values(error.response?.data?.errors || {}).flat().join('\n')
            || 'Gagal menyimpan riwayat';
            
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: errorMessage
        });
    } finally {
        submitButton.disabled = false;
    }
});

// Load data when page loads
document.addEventListener('DOMContentLoaded', loadJadwalData);
</script>
@endsection