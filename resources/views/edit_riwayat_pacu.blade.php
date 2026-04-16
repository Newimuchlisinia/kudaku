@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Edit Riwayat Pacu</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formTambahJadwal">
                            @csrf
                            <!-- Pilih Kuda -->
                            <div class="mb-3">
                                <label for="kuda_id" class="form-label">Kuda</label>
                                <select class="form-control" id="kuda_id" name="kuda_id" disabled>
                                    <option value="" disabled selected>Pilih Kuda</option>
                                    <!-- Options akan diisi melalui API -->
                                </select>
                                <!-- Tambahkan hidden input untuk menyimpan kuda_id -->
                                <input type="hidden" id="kuda_id_hidden" name="kuda_id">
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
                                <label for="waktu_mulai" class="form-label">Waktu Mulai (Format 24 Jam)</label>
                                <input type="time" 
                                       class="form-control" 
                                       id="waktu_mulai" 
                                       name="waktu_mulai" 
                                       required>
                            </div>

                            <!-- Waktu Selesai -->
                            <div class="mb-3">
                                <label for="waktu_selesai" class="form-label">Waktu Selesai (Format 24 Jam)</label>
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

                            <!-- Status Pacu -->
                            <div class="mb-3">
                                <label for="status" class="form-label">Status Pacu</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="terlaksana">Terlaksana</option>
                                    <option value="tidak terlaksana">Tidak Terlaksana</option>
                                </select>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Update Riwayat</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const token = localStorage.getItem('token');
const API_URL = 'http://127.0.0.1:8000';
const jadwalId = window.location.pathname.split('/').pop();

// Load daftar kuda
async function loadKudaOptions() {
    try {
        const response = await axios.get(`${API_URL}/api/kuda`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        
        const kudaSelect = document.getElementById('kuda_id');
        kudaSelect.innerHTML = '<option value="" disabled>Pilih Kuda</option>';
        
        // Periksa struktur response
        console.log('Response kuda:', response.data);
        
        // Pastikan mengakses data dengan struktur yang benar
        const kudaList = response.data.data || response.data;
        
        if (Array.isArray(kudaList)) {
            kudaList.forEach(kuda => {
                if (kuda.status_kuda === 'hidup') {
                    const option = new Option(kuda.nama_kuda, kuda.id);
                    kudaSelect.add(option);
                }
            });
        } else {
            console.error('Data kuda bukan array:', kudaList);
        }
    } catch (error) {
        console.error('Error loading kuda:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat daftar kuda'
        });
    }
}

// Load data riwayat yang akan diedit
async function loadJadwalData() {
    try {
        const response = await axios.get(`${API_URL}/api/riwayat_pacu/${jadwalId}`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        
        console.log('Response riwayat:', response.data);
        const riwayat = response.data.data;
        
        if (riwayat) {
            // Set peternak_id sebagai data attribute
            const kudaIdHidden = document.getElementById('kuda_id_hidden');
            kudaIdHidden.value = riwayat.kuda_id;
            kudaIdHidden.setAttribute('data-peternak-id', riwayat.peternak_id);

            // Format waktu ke HH:mm
            const formatTime = (timeString) => {
                if (!timeString) return '';
                if (timeString.includes('T')) {
                    const time = timeString.split('T')[1];
                    return time.substring(0, 5);
                }
                return timeString.substring(0, 5);
            };

            // Format tanggal ke YYYY-MM-DD
            const formatDate = (dateString) => {
                if (!dateString) return '';
                const date = new Date(dateString);
                return date.toISOString().split('T')[0];
            };

            // Isi form dengan data yang ada
            document.getElementById('kuda_id').value = riwayat.kuda_id;
            document.getElementById('tanggal').value = formatDate(riwayat.tanggal);
            document.getElementById('waktu_mulai').value = formatTime(riwayat.waktu_mulai);
            document.getElementById('waktu_selesai').value = formatTime(riwayat.waktu_selesai);
            document.getElementById('lokasi').value = riwayat.lokasi;
            document.getElementById('nama_joki').value = riwayat.nama_joki;
            document.getElementById('kontak_joki').value = riwayat.kontak_joki;
            document.getElementById('status').value = riwayat.status;
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat data riwayat'
        });
    }
}

// Handle form submission untuk update
document.getElementById('formTambahJadwal').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const data = Object.fromEntries(formData);
        
        // Gunakan kuda_id dari hidden input
        data.kuda_id = document.getElementById('kuda_id_hidden').value;
        // Tambahkan peternak_id jika diperlukan
        data.peternak_id = document.getElementById('kuda_id_hidden').getAttribute('data-peternak-id');
        
        // Format waktu ke H:i
        data.waktu_mulai = data.waktu_mulai.substring(0, 5);
        data.waktu_selesai = data.waktu_selesai.substring(0, 5);

        console.log('Data yang akan dikirim:', data); // Untuk debugging

        const response = await axios.put(`${API_URL}/api/riwayat_pacu/${jadwalId}`, data, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.data.status === 'success') {
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Riwayat pacu berhasil diupdate'
            });
            window.location.href = '/kuda_detail/' + data.kuda_id;
        }
    } catch (error) {
        console.error('Error:', error);
        // Tampilkan detail error validasi
        if (error.response?.status === 422) {
            const errors = error.response.data.errors;
            const errorMessages = Object.values(errors).flat().join('\n');
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                text: errorMessages
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: error.response?.data?.message || 'Terjadi kesalahan saat mengupdate riwayat'
            });
        }
    } finally {
        submitButton.disabled = false;
    }
});

// Load data saat halaman dimuat
document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = '/login';
        return;
    }
    
    try {
        // Load data secara berurutan
        await loadKudaOptions();
        await loadJadwalData();
    } catch (error) {
        console.error('Error loading data:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan saat memuat data'
        });
    }
});
</script>
@endsection