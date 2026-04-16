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
                            <!-- Nama Kuda (readonly) -->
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

                            <!-- Status -->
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

// Ambil kuda_id dari URL
const urlParams = new URLSearchParams(window.location.search);
const kudaId = urlParams.get('kuda_id');

async function loadKudaData() {
    try {
        if (!kudaId) {
            throw new Error('ID Kuda tidak ditemukan');
        }

        // Get kuda data
        const kudaResponse = await axios.get(`${API_URL}/api/kuda/${kudaId}`, {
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

        const kuda = kudaResponse.data;
        const peternakId = profileResponse.data.data.id;

        // Set form values
        document.getElementById('kuda_id').value = kuda.id;
        document.getElementById('nama_kuda').value = kuda.nama_kuda;

        // Add hidden peternak_id input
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
            text: error.response?.data?.message || error.message || 'Gagal memuat data'
        }).then(() => {
            window.location.href = '/kuda';
        });
    }
}

// Handle form submit
document.getElementById('formRiwayatPacu').addEventListener('submit', async function(e) {
    e.preventDefault();
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const formData = {
            kuda_id: document.getElementById('kuda_id').value,
            peternak_id: document.getElementById('peternak_id').value, // Ambil dari hidden input
            tanggal: document.getElementById('tanggal').value,
            waktu_mulai: document.getElementById('waktu_mulai').value.substring(0, 5),
            waktu_selesai: document.getElementById('waktu_selesai').value.substring(0, 5),
            lokasi: document.getElementById('lokasi').value,
            nama_joki: document.getElementById('nama_joki').value,
            kontak_joki: document.getElementById('kontak_joki').value,
            status: document.getElementById('status').value
        };

        console.log('Data yang dikirim:', formData); // Untuk debugging

        const response = await axios.post(`${API_URL}/api/riwayat_pacu`, formData, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.status === 201) {
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Riwayat pacu berhasil ditambahkan'
            });
            
            window.location.href = `/kuda_detail/${formData.kuda_id}`;
        }
    } catch (error) {
        console.error('Error:', error);
        let errorMessage = 'Terjadi kesalahan saat menyimpan data';
        
        if (error.response?.data?.message) {
            errorMessage = error.response.data.message;
        }
        
        if (error.response?.data?.errors) {
            errorMessage += '\n' + Object.values(error.response.data.errors).join('\n');
        }
        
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
document.addEventListener('DOMContentLoaded', loadKudaData);
</script>
@endsection