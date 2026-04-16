@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Edit Data Kuda</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formEditKuda" enctype="multipart/form-data">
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
                                    <i class="fas fa-save me-2"></i>Update Data Kuda</button>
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
    const token = localStorage.getItem('token');
    const kudaId = window.location.pathname.split('/').pop(); // Ambil ID dari URL

    // Fungsi format tanggal untuk input
    function formatDateForInput(dateString) {
        const date = new Date(dateString);
        return date.toISOString().split('T')[0];
    }

    // Load data kuda
    async function loadKudaData() {
        try {
            const response = await axios.get(`http://127.0.0.1:8000/api/kuda/${kudaId}`, {
                headers: {
                    Authorization: `Bearer ${token}`,
                }
            });

            const kuda = response.data;
            document.getElementById('namaKuda').value = kuda.nama_kuda;
            document.getElementById('statusKuda').value = kuda.status_kuda;
            document.getElementById('jenisKelamin').value = kuda.jenis_kelamin;
            document.getElementById('tanggalLahir').value = formatDateForInput(kuda.tanggal_lahir);
            document.getElementById('ras').value = kuda.ras;
            document.getElementById('warna').value = kuda.warna;
            document.getElementById('statusKesehatan').value = kuda.status_kesehatan.toLowerCase();
            document.getElementById('tinggi').value = kuda.tinggi;
            document.getElementById('berat').value = kuda.berat;
            document.getElementById('tanggalMasukPeternakan').value = formatDateForInput(kuda.tanggal_masuk_peternakan);
            if (kuda.tanggal_kuda_keluar) {
                document.getElementById('tanggalKudaKeluar').value = formatDateForInput(kuda.tanggal_kuda_keluar);
            }
        } catch (error) {
            console.error('Error loading kuda data:', error);
            if (error.response?.status === 401) {
                Swal.fire('Session Expired', 'Silakan login ulang.', 'warning').then(() => {
                    localStorage.removeItem('token');
                    window.location.href = '/login';
                });
            } else {
                Swal.fire('Error', 'Gagal memuat data kuda.', 'error');
            }
        }
    }

    // Submit form
    document.getElementById('formEditKuda').addEventListener('submit', async function (e) {
        e.preventDefault();
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;

        try {
            const formData = new FormData(this);
            const response = await axios.post(`http://127.0.0.1:8000/api/kuda/${kudaId}?_method=PUT`, formData, {
                headers: {
                    Authorization: `Bearer ${token}`,
                    'Content-Type': 'multipart/form-data',
                },
            });

            Swal.fire('Berhasil', 'Data kuda berhasil diperbarui!', 'success').then(() => {
                window.location.href = '/kuda';
            });
        } catch (error) {
            console.error('Error updating kuda data:', error);
            const errorMessage = error.response?.data?.message || 'Terjadi kesalahan saat memperbarui data.';
            Swal.fire('Gagal', errorMessage, 'error');
        } finally {
            submitButton.disabled = false;
        }
    });

    // Load data saat halaman siap
    document.addEventListener('DOMContentLoaded', loadKudaData);
</script>

@endsection
