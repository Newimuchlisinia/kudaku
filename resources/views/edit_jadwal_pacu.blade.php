@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Tambah Riwayat Pacu</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formTambahJadwal">
                            @csrf
                            <!-- Pilih Kuda -->
                            <div class="mb-3">
                                <label for="kuda_id" class="form-label">Pilih Kuda</label>
                                <select class="form-control" id="kuda_id" name="kuda_id" required>
                                    <option value="" disabled selected>Pilih Kuda</option>
                                    <!-- Options akan diisi melalui API -->
                                </select>
                            </div>

                            <!-- Tanggal -->
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" 
                                       class="form-control" 
                                       id="tanggal" 
                                       name="tanggal" 
                                       min="<?php echo date('Y-m-d'); ?>"
                                       required>
                            </div>

                            <!-- Waktu Mulai -->
                            <div class="mb-3">
                                <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                                <input type="time" 
                                       class="form-control" 
                                       id="waktu_mulai" 
                                       name="waktu_mulai" 
                                       required>
                            </div>

                            <!-- Waktu Selesai -->
                            <div class="mb-3">
                                <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                                <input type="time" 
                                       class="form-control" 
                                       id="waktu_selesai" 
                                       name="waktu_selesai" 
                                       required>
                            </div>

                            <!-- Lokasi -->
                            <div class="mb-3">
                                <label for="lokasi" class="form-label">Lokasi</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="lokasi" 
                                       name="lokasi" 
                                       required>
                            </div>

                            <!-- Nama Joki -->
                            <div class="mb-3">
                                <label for="nama_joki" class="form-label">Nama Joki</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nama_joki" 
                                       name="nama_joki" 
                                       required>
                            </div>

                            <!-- Kontak Joki -->
                            <div class="mb-3">
                                <label for="kontak_joki" class="form-label">Kontak Joki</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="kontak_joki" 
                                       name="kontak_joki" 
                                       maxlength="20"
                                       required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Update Jadwal</button>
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
// Ubah API_URL ke port 8000 karena API berjalan di port tersebut
const API_URL = 'http://127.0.0.1:8000';  // Port API
const token = localStorage.getItem('token');
if (!token) {
    window.location.href = '/login';
}
const jadwalId = window.location.pathname.split('/').pop();

// Load data jadwal dan isi form
async function loadJadwalData() {
    try {
        const response = await axios.get(`${API_URL}/api/jadwal_pacu/${jadwalId}`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        
        const jadwal = response.data.data;
        
        // Set nilai form dari data jadwal
        document.getElementById('kuda_id').value = jadwal.kuda_id;
        document.getElementById('tanggal').value = jadwal.tanggal;
        document.getElementById('waktu_mulai').value = jadwal.waktu_mulai;
        document.getElementById('waktu_selesai').value = jadwal.waktu_selesai;
        document.getElementById('lokasi').value = jadwal.lokasi;
        document.getElementById('nama_joki').value = jadwal.nama_joki;
        document.getElementById('kontak_joki').value = jadwal.kontak_joki;
        
        // Tambahkan peternak_id sebagai hidden input
        const peternakIdInput = document.createElement('input');
        peternakIdInput.type = 'hidden';
        peternakIdInput.name = 'peternak_id';
        peternakIdInput.value = jadwal.peternak_id;
        document.getElementById('formTambahJadwal').appendChild(peternakIdInput);
        
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat data jadwal'
        });
    }
}

// Load daftar kuda
async function loadKudaOptions() {
    try {
        const response = await axios.get(`${API_URL}/api/kuda`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        
        const kudaSelect = document.getElementById('kuda_id');
        response.data.forEach(kuda => {
            const option = new Option(kuda.nama_kuda, kuda.id);
            kudaSelect.add(option);
        });
    } catch (error) {
        console.error('Error loading kuda:', error);
    }
}

// Handle form submission untuk menyimpan ke riwayat
document.getElementById('formTambahJadwal').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        // Convert FormData ke object
        const data = Object.fromEntries(formData.entries());
        
        // Format waktu ke H:i
        data.waktu_mulai = data.waktu_mulai.substring(0, 5);  // Ambil hanya HH:mm
        data.waktu_selesai = data.waktu_selesai.substring(0, 5);  // Ambil hanya HH:mm
        
        // Tambahkan status
        data.status = 'terlaksana';
        
        console.log('Sending data:', data);
        
        const response = await axios.post(`${API_URL}/api/riwayat_pacu`, data, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.data.status === 'success') {
            // Hapus jadwal lama
            await axios.delete(`${API_URL}/api/jadwal_pacu/${jadwalId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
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
        console.log('Error response:', error.response?.data);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || 'Terjadi kesalahan saat menyimpan riwayat'
        });
    } finally {
        submitButton.disabled = false;
    }
});

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', async () => {
    await loadKudaOptions();
    await loadJadwalData();
});
</script>
@endsection