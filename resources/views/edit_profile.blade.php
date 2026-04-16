@extends('layouts.app')

@section('content')
<!-- Tambahkan SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-center mb-4">Edit Profile</h2>
                <div class="card">
                    <div class="card-body">
                        <form id="formEditProfile" enctype="multipart/form-data">
                            @csrf
                            <!-- Foto Profile -->
                            <div class="mb-3 text-center">
                                <img id="previewImg" src="img/avatar.jpg" 
                                     class="rounded-circle border border-secondary mb-3"
                                     style="width: 150px; height: 150px; object-fit: cover;">
                                <div>
                                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                </div>
                            </div>

                            <!-- Nama -->
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <!-- Nama Peternakan -->
                            <div class="mb-3">
                                <label for="nama_peternakan" class="form-label">Nama Peternakan</label>
                                <input type="text" class="form-control" id="nama_peternakan" name="nama_peternakan" required>
                            </div>

                            <!-- Alamat Peternakan -->
                            <div class="mb-3">
                                <label for="alamat_peternakan" class="form-label">Alamat Peternakan</label>
                                <textarea class="form-control" id="alamat_peternakan" name="alamat_peternakan" required></textarea>
                            </div>

                            <!-- No Telepon -->
                            <div class="mb-3">
                                <label for="no_telepon" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" id="no_telepon" name="no_telepon" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i> Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = '/login';
        return;
    }

    // Load data profile
    try {
        // Ambil ID peternak dari profile
        const profileResponse = await axios.get('http://127.0.0.1:8000/api/profile', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });

        console.log('Profile Response:', profileResponse.data);

        if (profileResponse.data.success) {
            const peternakId = profileResponse.data.data.id;
            
            // Ambil detail peternak
            const response = await axios.get(`http://127.0.0.1:8000/api/peternak/${peternakId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            console.log('Peternak Detail Response:', response.data);

            // Response langsung berisi data peternak
            const peternak = response.data;
            
            // Isi form dengan data yang ada
            document.getElementById('nama').value = peternak.nama || '';
            document.getElementById('email').value = peternak.email || '';
            document.getElementById('nama_peternakan').value = peternak.nama_peternakan || '';
            document.getElementById('alamat_peternakan').value = peternak.alamat_peternakan || '';
            document.getElementById('no_telepon').value = peternak.no_telepon || '';
            
            if (peternak.foto) {
                document.getElementById('previewImg').src = `http://127.0.0.1:8000/storage/${peternak.foto}`;
            }
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat data profile'
        });
    }

    // Preview foto yang dipilih
    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // Handle form submission
    document.getElementById('formEditProfile').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;

        try {
            // Ambil ID peternak dari profile
            const profileResponse = await axios.get('http://127.0.0.1:8000/api/profile', {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });

            if (!profileResponse.data.success) {
                throw new Error('Gagal mendapatkan ID peternak');
            }

            const peternakId = profileResponse.data.data.id;

            // Update profile menggunakan PUT request
            const response = await axios.post(`http://127.0.0.1:8000/api/peternak/${peternakId}`, formData, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'multipart/form-data',
                    'X-HTTP-Method-Override': 'PUT'
                }
            });

            console.log('Update Response:', response.data);

            // Tampilkan SweetAlert sukses
            await Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Profile berhasil diupdate',
                showConfirmButton: false,
                timer: 1500
            });

            // Redirect ke halaman profile
            setTimeout(() => {
                window.location.href = '/profile';
            }, 1500);

        } catch (error) {
            console.error('Error:', error);
            // Tampilkan SweetAlert error
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: error.response?.data?.message || 'Gagal mengupdate profile',
                confirmButtonColor: '#3085d6'
            });
        } finally {
            submitButton.disabled = false;
        }
    });
});
</script>
@endsection