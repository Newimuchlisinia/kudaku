@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Tambah Jadwal Pemeriksaan</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formTambahJadwal">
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
                                <input type="date" 
                                       class="form-control" 
                                       id="tanggal" 
                                       name="tanggal" 
                                       min="<?php echo date('Y-m-d'); ?>"
                                       required>
                            </div>

                            <!-- Jam -->
                            <div class="mb-3">
                                <label for="jam" class="form-label">Jam</label>
                                <input type="time" 
                                       class="form-control" 
                                       id="jam" 
                                       name="jam" 
                                       required>
                            </div>

                            <!-- Jenis Pemeriksaan -->
                            <div class="mb-3">
                                <label for="pemeriksaan" class="form-label">Jenis Pemeriksaan</label>
                                <input type="text" 
                                    class="form-control" 
                                    id="pemeriksaan" 
                                    name="pemeriksaan" 
                                    required>
                            </div>
                                                        <!-- Catatan -->
                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan (Opsional)</label>
                                <textarea class="form-control" 
                                          id="catatan" 
                                          name="catatan" 
                                          rows="3"
                                          maxlength="1000"></textarea>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>Simpan Jadwal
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

// Load daftar kuda
async function loadKudaOptions() {
    try {
        const response = await axios.get(`${API_URL}/api/kuda`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`
            }
        });
        
        const kudaSelect = document.getElementById('kuda_id');
        response.data.forEach(kuda => {
            if (kuda.status_kuda === 'hidup') {
                const option = new Option(kuda.nama_kuda, kuda.id);
                kudaSelect.add(option);
            }
        });
    } catch (error) {
        console.error('Error loading kuda:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat data kuda'
        });
    }
}

document.addEventListener('DOMContentLoaded', loadKudaOptions);

// Handle form submission
document.getElementById('formTambahJadwal').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const response = await axios.post(`${API_URL}/api/jadwal-pemeriksaan`, Object.fromEntries(formData), {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Jadwal pemeriksaan berhasil ditambahkan'
            });
            window.location.href = '/jadwal_pemeriksaan';
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || 'Terjadi kesalahan saat menambahkan jadwal'
        });
    } finally {
        submitButton.disabled = false;
    }
});
</script>
@endsection