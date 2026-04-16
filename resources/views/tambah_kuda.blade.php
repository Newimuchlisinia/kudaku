@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Tambah Data Kuda</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formTambahKuda" enctype="multipart/form-data">
                            @csrf
                            <div class="text-center mb-3">
                                <img src="{{ asset('img/kuda_avatar.jpg') }}" alt="Foto Kuda" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                                <br>
                                <input type="file" class="form-control mt-2" name="foto" accept=".jpeg,.jpg,.png">
                                <small class="text-muted">Maksimal ukuran file: 2MB. Format: JPG, JPEG, PNG</small>
                            </div>

                            <!-- Nama Kuda -->
                            <div class="mb-3">
                                <label for="namaKuda" class="form-label">Nama Kuda</label>
                                <input type="text" class="form-control" id="namaKuda" name="nama_kuda" required>
                            </div>

                            <!-- Status Kuda -->
                            <div class="mb-3">
                                <label for="statusKuda" class="form-label">Status Kuda</label>
                                <select class="form-control" id="statusKuda" name="status_kuda" required>
                                    <option value="" disabled selected>Pilih Status Kuda</option>
                                    <option value="hidup">Hidup</option>
                                    <option value="meninggal">Meninggal</option>
                                    <option value="hilang">Hilang</option>
                                    <option value="dipindahkan">Dipindahkan</option>
                                </select>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="mb-3">
                                <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-control" id="jenisKelamin" name="jenis_kelamin" required>
                                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                    <option value="Jantan">Jantan</option>
                                    <option value="Betina">Betina</option>
                                </select>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="mb-3">
                                <label for="tanggalLahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggalLahir" name="tanggal_lahir" required>
                            </div>

                            <!-- Ras -->
                            <div class="mb-3">
                                <label for="ras" class="form-label">Ras</label>
                                <input type="text" class="form-control" id="ras" name="ras" required>
                            </div>

                            <!-- Warna -->
                            <div class="mb-3">
                                <label for="warna" class="form-label">Warna</label>
                                <input type="text" class="form-control" id="warna" name="warna" required>
                            </div>

                            <!-- Status Kesehatan -->
                            <div class="mb-3">
                                <label for="statusKesehatan" class="form-label">Status Kesehatan</label>
                                <select class="form-control" id="statusKesehatan" name="status_kesehatan" required>
                                    <option value="" disabled selected>Pilih Status Kesehatan</option>
                                    <option value="sehat">Sehat</option>
                                    <option value="butuh perawatan">Butuh Perawatan</option>
                                </select>
                            </div>

                            <!-- Tinggi -->
                            <div class="mb-3">
                                <label for="tinggi" class="form-label">Tinggi (cm)</label>
                                <input type="number" class="form-control" id="tinggi" name="tinggi" required>
                            </div>

                            <!-- Berat -->
                            <div class="mb-3">
                                <label for="berat" class="form-label">Berat (kg)</label>
                                <input type="number" class="form-control" id="berat" name="berat" required>
                            </div>

                            <!-- Tanggal Masuk Peternakan -->
                            <div class="mb-3">
                                <label for="tanggalMasukPeternakan" class="form-label">Tanggal Masuk Peternakan</label>
                                <input type="date" class="form-control" id="tanggalMasukPeternakan" name="tanggal_masuk_peternakan" required>
                            </div>

                            <!-- Tanggal Kuda Keluar -->
                            <div class="mb-3">
                                <label for="tanggalKudaKeluar" class="form-label">Tanggal Kuda Keluar (Opsional)</label>
                                <input type="date" class="form-control" id="tanggalKudaKeluar" name="tanggal_kuda_keluar">
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Simpan Data Kuda</button>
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
document.getElementById('formTambahKuda').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true;

    try {
        // Validasi status kuda dan tanggal keluar
        const statusKuda = formData.get('status_kuda');
        const tanggalKeluar = formData.get('tanggal_kuda_keluar');
        
        if (['meninggal', 'hilang', 'dipindahkan'].includes(statusKuda) && !tanggalKeluar) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Error',
                text: 'Tanggal keluar harus diisi untuk status kuda: meninggal, hilang, atau dipindahkan!'
            });
            submitButton.disabled = false;
            return;
        }

        const response = await axios.post('http://127.0.0.1:8000/api/kuda', formData, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                'Content-Type': 'multipart/form-data'
            }
        });

        if (response.data.success) {
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data kuda berhasil ditambahkan'
            });
            window.location.href = '/kuda';
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.response?.data?.message || 'Terjadi kesalahan saat menambahkan data kuda'
        });
    } finally {
        submitButton.disabled = false;
    }
});

// Tambahkan event listener untuk status kuda
document.getElementById('statusKuda').addEventListener('change', function() {
    const statusKuda = this.value;
    const statusKesehatan = document.getElementById('statusKesehatan');
    const tanggalKeluarField = document.getElementById('tanggalKudaKeluar');

    if (['meninggal', 'hilang', 'dipindahkan'].includes(statusKuda)) {
        statusKesehatan.value = '-';
        statusKesehatan.disabled = true;
        tanggalKeluarField.required = true;
        tanggalKeluarField.parentElement.querySelector('label').textContent = 'Tanggal Kuda Keluar (Wajib diisi)';
    } else {
        statusKesehatan.disabled = false;
        statusKesehatan.value = '';
        tanggalKeluarField.required = false;
        tanggalKeluarField.parentElement.querySelector('label').textContent = 'Tanggal Kuda Keluar (Opsional)';
    }
});
</script>
@endsection
