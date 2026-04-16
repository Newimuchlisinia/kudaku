@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Tambah Riwayat Pemeriksaan</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formTambahRiwayat">
                            @csrf
                            <!-- Hidden input untuk jadwal_id -->
                            <input type="hidden" id="jadwal_id" name="jadwal_id">
                            
                            <!-- Pilih Kuda (disabled karena dari jadwal) -->
                            <div class="mb-3">
                                <label for="kuda_id" class="form-label">Kuda</label>
                                <select class="form-control" id="kuda_id" name="kuda_id" disabled>
                                    <option value="" disabled selected>Pilih Kuda</option>
                                </select>
                                <input type="hidden" id="kuda_id_hidden" name="kuda_id">
                                <input type="hidden" id="peternak_id_hidden" name="peternak_id">
                            </div>

                            <!-- Pemeriksaan -->
                            <div class="mb-3">
                                <label for="pemeriksaan" class="form-label">Jenis Pemeriksaan</label>
                                <input type="text" class="form-control" id="pemeriksaan" name="pemeriksaan" required>
                            </div>

                            <!-- Tanggal -->
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            </div>

                            <!-- Hasil Pemeriksaan -->
                            <div class="mb-3">
                                <label for="hasil_pemeriksaan" class="form-label">Hasil Pemeriksaan</label>
                                <textarea class="form-control" id="hasil_pemeriksaan" name="hasil_pemeriksaan" rows="3"></textarea>
                            </div>

                            <!-- Pemeriksa -->
                            <div class="mb-3">
                                <label for="pemeriksa" class="form-label">Nama Pemeriksa</label>
                                <input type="text" class="form-control" id="pemeriksa" name="pemeriksa">
                            </div>

                            <!-- Kontak Pemeriksa -->
                            <div class="mb-3">
                                <label for="kontak_pemeriksa" class="form-label">Kontak Pemeriksa</label>
                                <input type="text" class="form-control" id="kontak_pemeriksa" name="kontak_pemeriksa">
                            </div>

                            <!-- Status Pemeriksaan -->
                            <div class="mb-3">
                                <label for="status_pemeriksaan" class="form-label">Status Pemeriksaan</label>
                                <select class="form-control" id="status_pemeriksaan" name="status_pemeriksaan" required>
                                    <option value="terlaksana">Terlaksana</option>
                                    <option value="tidak terlaksana">Tidak Terlaksana</option>
                                </select>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Simpan Riwayat</button>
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
const API_URL = 'http://127.0.0.1:8000';
const token = localStorage.getItem('token');
const jadwalId = window.location.pathname.split('/').pop();

// Load data jadwal yang akan dijadikan riwayat
async function loadJadwalData() {
    try {
        const response = await axios.get(`${API_URL}/api/jadwal-pemeriksaan/${jadwalId}`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });

        const jadwal = response.data.data;
        
        // Isi form dengan data jadwal
        document.getElementById('kuda_id').value = jadwal.kuda_id;
        document.getElementById('kuda_id_hidden').value = jadwal.kuda_id;
        document.getElementById('peternak_id_hidden').value = jadwal.peternak_id;
        document.getElementById('pemeriksaan').value = jadwal.pemeriksaan;
        document.getElementById('tanggal').value = jadwal.tanggal;
        document.getElementById('jadwal_id').value = jadwal.id;
        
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
document.getElementById('formTambahRiwayat').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const data = Object.fromEntries(formData);
        
        // Simpan ke riwayat
        const response = await axios.post(`${API_URL}/api/riwayat_pemeriksaan`, data, {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.data) {
            // Hapus jadwal setelah berhasil disimpan ke riwayat
            await axios.delete(`${API_URL}/api/jadwal-pemeriksaan/${jadwalId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Riwayat pemeriksaan berhasil disimpan'
            });
            
            window.location.href = '/kuda_detail/' + data.kuda_id;
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || 'Gagal menyimpan riwayat pemeriksaan'
        });
    } finally {
        submitButton.disabled = false;
    }
});

// Load data saat halaman dimuat
document.addEventListener('DOMContentLoaded', loadJadwalData);
</script>
@endsection