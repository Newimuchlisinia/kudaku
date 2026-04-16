@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Tambah Petugas</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formTambahPetugas" enctype="multipart/form-data">
                            @csrf
                            <!-- Foto -->
                            <div class="text-center mb-3">
                                <img src="{{ asset('img/avatar.jpg') }}" alt="Foto Petugas" class="rounded-circle" id="previewFotoPetugas" style="width: 100px; height: 100px; object-fit: cover;">
                                <br>
                                <input type="file" class="form-control mt-2" name="foto" accept=".jpeg,.jpg,.png">
                                <small class="text-muted">Maksimal ukuran file: 2MB. Format: JPG, JPEG, PNG</small>
                            </div>

                            <!-- Nama Petugas -->
                            <div class="mb-3">
                                <label for="namaPetugas" class="form-label">Nama Petugas</label>
                                <input type="text" class="form-control" id="namaPetugas" name="nama_petugas" required>
                            </div>

                            <!-- Kontak -->
                            <div class="mb-3">
                                <label for="kontak" class="form-label">Kontak</label>
                                <input type="text" class="form-control" id="kontak" name="kontak" required>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="mb-3">
                                <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-control" id="jenisKelamin" name="jenis_kelamin" required>
                                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="mb-3">
                                <label for="tanggalLahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggalLahir" name="tanggal_lahir" required>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" required rows="3"></textarea>
                            </div>

                            <!-- Tanggal Masuk Kerja -->
                            <div class="mb-3">
                                <label for="tanggalMasukKerja" class="form-label">Tanggal Masuk Kerja</label>
                                <input type="date" class="form-control" id="tanggalMasukKerja" name="tanggal_masuk_kerja" required>
                            </div>

                            <!-- Tanggal Keluar Kerja -->
                            <div class="mb-3">
                                <label for="tanggalKeluarKerja" class="form-label">Tanggal Keluar Kerja (Opsional)</label>
                                <input type="date" class="form-control" id="tanggalKeluarKerja" name="tanggal_keluar_kerja">
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Simpan Data Petugas</button>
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
document.addEventListener('DOMContentLoaded', function() {
    const token = localStorage.getItem('token');
    console.log('Token exists:', !!token);

    if (!token) {
        window.location.href = '/login';
        return;
    }

    axios.get('http://127.0.0.1:8000/api/profile', {
        headers: {
            'Authorization': `Bearer ${token}`
        }
    }).then(response => {
        console.log('Logged in user:', response.data);
    }).catch(error => {
        console.error('Error fetching user:', error);
        if (error.response?.status === 401) {
            localStorage.removeItem('token');
            window.location.href = '/login';
        }
    });

    const form = document.getElementById('formTambahPetugas');
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;

        try {
            const response = await axios.post('http://127.0.0.1:8000/api/petugas', formData, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                    'Content-Type': 'multipart/form-data'
                }
            });

            if (response.data.success) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.data.message
                });
                window.location.href = '/petugas';
            }
        } catch (error) {
            console.error('Error:', error);
            if (error.response?.status === 401) {
                localStorage.removeItem('token');
                window.location.href = '/login';
                return;
            }
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: error.response?.data?.message || 'Terjadi kesalahan saat menambahkan data petugas'
            });
        } finally {
            submitButton.disabled = false;
        }
    });

    // Validasi tanggal
    document.getElementById('tanggalMasukKerja').addEventListener('change', function() {
        const tanggalKeluarKerja = document.getElementById('tanggalKeluarKerja');
        tanggalKeluarKerja.min = this.value;
    });

    // Update preview foto dengan selector yang lebih spesifik
    const fotoInput = document.querySelector('input[name="foto"]');
    const previewImg = document.getElementById('previewFotoPetugas');  // Gunakan ID spesifik

    fotoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endsection
