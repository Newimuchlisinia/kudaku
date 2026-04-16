@extends('layouts.app')

@section('content')
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Edit Petugas</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formEditPetugas" enctype="multipart/form-data">
                            @csrf
                            <!-- Foto -->
                            <div class="text-center mb-3">
                                <img id="previewFoto" src="{{ asset('img/avatar.jpg') }}" 
                                     alt="Foto Petugas" class="rounded-circle" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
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
                                    <i class="fas fa-save me-2"></i>Simpan Perubahan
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
document.addEventListener('DOMContentLoaded', async function() {
    const token = localStorage.getItem('token');
    const petugasId = window.location.pathname.split('/').pop();
    const API_URL = 'http://127.0.0.1:8000';

    if (!token) {
        window.location.href = '/login';
        return;
    }

    // Fungsi untuk mengambil data petugas
    async function loadPetugasData() {
        try {
            const response = await axios.get(`${API_URL}/api/petugas/${petugasId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            if (response.data.success) {
                const petugas = response.data.data;
                
                // Format tanggal ke YYYY-MM-DD
                function formatDate(dateString) {
                    if (!dateString) return '';
                    const date = new Date(dateString);
                    return date.toISOString().split('T')[0];
                }
                
                // Set nilai-nilai form
                document.getElementById('namaPetugas').value = petugas.nama_petugas;
                document.getElementById('kontak').value = petugas.kontak;
                document.getElementById('jenisKelamin').value = petugas.jenis_kelamin;
                document.getElementById('tanggalLahir').value = formatDate(petugas.tanggal_lahir);
                document.getElementById('alamat').value = petugas.alamat;
                document.getElementById('tanggalMasukKerja').value = formatDate(petugas.tanggal_masuk_kerja);
                if (petugas.tanggal_keluar_kerja) {
                    document.getElementById('tanggalKeluarKerja').value = formatDate(petugas.tanggal_keluar_kerja);
                }

                // Set foto preview
                if (petugas.foto) {
                    document.getElementById('previewFoto').src = `${API_URL}/storage/${petugas.foto}`;
                }
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal memuat data petugas'
            });
        }
    }

    // Load data petugas saat halaman dimuat
    await loadPetugasData();

    // Handle form submission
    const form = document.getElementById('formEditPetugas');
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;

        try {
            const response = await axios.post(`${API_URL}/api/petugas/${petugasId}`, formData, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                    'Content-Type': 'multipart/form-data',
                    'X-HTTP-Method-Override': 'PUT'
                }
            });

            if (response.data.success) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data petugas berhasil diperbarui'
                });
                window.location.href = '/petugas';
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: error.response?.data?.message || 'Gagal memperbarui data petugas'
            });
        } finally {
            submitButton.disabled = false;
        }
    });

    // Preview foto
    const fotoInput = document.querySelector('input[name="foto"]');
    const previewImg = document.getElementById('previewFoto');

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

    // Validasi tanggal
    document.getElementById('tanggalMasukKerja').addEventListener('change', function() {
        const tanggalKeluarKerja = document.getElementById('tanggalKeluarKerja');
        tanggalKeluarKerja.min = this.value;
    });
});
</script>
@endsection
