@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Edit Jadwal Pemeriksaan</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formEditJadwal">
                            @csrf
                            <!-- Pilih Kuda -->
                            <div class="mb-3">
                                <label for="kuda_id" class="form-label">Pilih Kuda</label>
                                <select class="form-control" id="kuda_id" name="kuda_id" required>
                                    <option value="" disabled selected>Pilih Kuda</option>
                                </select>
                            </div>

                            <!-- Tanggal -->
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            </div>

                            <!-- Jam -->
                            <div class="mb-3">
                                <label for="jam" class="form-label">Jam</label>
                                <input type="time" class="form-control" id="jam" name="jam" required>
                            </div>

                            <!-- Pemeriksaan -->
                            <div class="mb-3">
                                <label for="pemeriksaan" class="form-label">Jenis Pemeriksaan</label>
                                <input type="text" class="form-control" id="pemeriksaan" name="pemeriksaan" required>
                            </div>

                            <!-- Catatan -->
                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan (Opsional)</label>
                                <textarea class="form-control" id="catatan" name="catatan" rows="3"></textarea>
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
                const option = new Option(kuda.nama_kuda, kuda.id);
                kudaSelect.add(option);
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

// Load data jadwal yang akan diedit
async function loadJadwalData() {
    try {
        // Load kuda options first
        await loadKudaOptions();
        
        const response = await axios.get(`${API_URL}/api/jadwal-pemeriksaan/${jadwalId}`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });
        
        const jadwal = response.data.data;
        console.log('Loaded jadwal data:', jadwal);

        if (jadwal) {
            // Set form values
            document.getElementById('kuda_id').value = jadwal.kuda_id;
            document.getElementById('tanggal').value = jadwal.tanggal;
            document.getElementById('jam').value = jadwal.jam.replace('.', ':');
            document.getElementById('pemeriksaan').value = jadwal.pemeriksaan;
            document.getElementById('catatan').value = jadwal.catatan || '';
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat data jadwal'
        });
    }
}

// Handle form submission
document.getElementById('formEditJadwal').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const data = Object.fromEntries(formData);
        
        const response = await axios.put(`${API_URL}/api/jadwal-pemeriksaan/${jadwalId}`, data, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        await Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Jadwal pemeriksaan berhasil diupdate',
            timer: 1500,
            showConfirmButton: false
        });

        window.location.href = '/jadwal_pemeriksaan';
    } catch (error) {
        console.error('Error:', error);
        let errorMessage = 'Terjadi kesalahan saat mengupdate jadwal';
        
        if (error.response?.data?.message) {
            errorMessage = error.response.data.message;
        }
        if (error.response?.data?.errors) {
            errorMessage = Object.values(error.response.data.errors).join('\n');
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

// Ubah urutan loading data
document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = '/login';
        return;
    }
    
    try {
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