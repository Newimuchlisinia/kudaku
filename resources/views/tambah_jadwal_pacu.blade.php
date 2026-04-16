@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Tambah Jadwal Pacu</h2>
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
                                    <i class="fas fa-save me-2"></i>Simpan Jadwal</button>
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
// Load daftar kuda saat halaman dimuat
async function loadKudaOptions() {
    try {
        const response = await axios.get('http://127.0.0.1:8000/api/kuda', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`
            }
        });
        
        const kudaSelect = document.getElementById('kuda_id');
        response.data.forEach(kuda => {
            if (kuda.status_kuda === 'hidup' && kuda.status_kesehatan !== 'butuh perawatan') {
                const option = new Option(kuda.nama_kuda, kuda.id);
                kudaSelect.add(option);
            }
        });

        if (kudaSelect.options.length <= 1) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: 'Tidak ada kuda yang tersedia untuk dijadwalkan pacu. Pastikan status kesehatan kuda dalam kondisi baik.'
            });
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

document.addEventListener('DOMContentLoaded', loadKudaOptions);

// Handle form submission
document.getElementById('formTambahJadwal').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        const response = await axios.post('http://127.0.0.1:8000/api/jadwal_pacu', Object.fromEntries(formData), {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                'Content-Type': 'application/json'
            }
        });

        if (response.data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Jadwal pacu berhasil ditambahkan'
            });
            window.location.href = '/jadwal_pacu';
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