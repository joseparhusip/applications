@extends('layouts.app')

@section('content')
<div class="edit-profile-container">
    <div class="edit-profile-wrapper">
        <h2 class="edit-profile-title">Edit Profil</h2>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <div class="edit-profile-form-container">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('patch')

                <div class="profile-image-section">
                    <label for="image" class="profile-image-label">
                        {{-- Logika untuk menampilkan gambar profil --}}
                        @if(Auth::user()->profile_image)
                            <img id="profile-image-preview" 
                                 src="{{ asset('storage/' . Auth::user()->profile_image) }}" 
                                 alt="Profile Image" 
                                 class="profile-image-preview">
                        @else
                            {{-- Jika tidak ada gambar, tampilkan placeholder --}}
                            <div class="profile-image-placeholder">
                                <span class="placeholder-text">🖼️</span>
                            </div>
                        @endif
                        <span class="change-image-text">Ganti Gambar Profil</span>
                    </label>
                    <input type="file" name="image" id="image" class="hidden-input" onchange="previewImage(event)">
                    @error('image')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="name" class="form-label">Nama:</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name', Auth::user()->name) }}" 
                           class="form-input">
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           value="{{ old('email', Auth::user()->email) }}" 
                           class="form-input">
                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_telepon" class="form-label">Nomor Telepon:</label>
                    <input type="text" 
                           name="no_telepon" 
                           id="no_telepon" 
                           value="{{ old('no_telepon', Auth::user()->nomor_handphone) }}" 
                           class="form-input">
                    @error('no_telepon')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('profile-image-preview');
            // Pastikan elemen output ada sebelum mencoba mengubah src
            if (output) {
                output.src = reader.result;
            } else {
                // Jika elemen img tidak ada (karena placeholder div), buat elemen img baru
                const placeholder = document.querySelector('.profile-image-placeholder');
                if (placeholder) {
                    const newImage = document.createElement('img');
                    newImage.id = 'profile-image-preview';
                    newImage.src = reader.result;
                    newImage.alt = 'Profile Image';
                    newImage.className = 'profile-image-preview';
                    placeholder.parentNode.replaceChild(newImage, placeholder);
                }
            }
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<style>
/* ===== EDIT PROFILE STYLING ===== */
.edit-profile-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 2rem 1rem;
    font-family: 'Poppins', sans-serif;
}

.edit-profile-wrapper {
    max-width: 500px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.edit-profile-title {
    text-align: center;
    font-size: 1.75rem;
    font-weight: 700;
    color: #333;
    padding: 2rem 2rem 1rem 2rem;
    margin: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.edit-profile-form-container {
    padding: 2rem;
}

/* ===== ALERT STYLING ===== */
.alert {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 12px;
    font-weight: 500;
    text-align: center;
    animation: fadeIn 0.4s ease-in;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    border: 1px solid #c3e6cb;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== PROFILE IMAGE SECTION ===== */
.profile-image-section {
    margin-bottom: 2rem;
    text-align: center;
}

.profile-image-label {
    display: inline-block;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.profile-image-label:hover {
    transform: scale(1.05);
}

.profile-image-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #e2e8f0;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.profile-image-label:hover .profile-image-preview {
    border-color: #8A63D2;
    box-shadow: 0 12px 30px rgba(138, 99, 210, 0.3);
}

.change-image-text {
    display: block;
    margin-top: 0.75rem;
    color: #8A63D2;
    font-weight: 600;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.profile-image-label:hover .change-image-text {
    color: #764ba2;
}

.hidden-input {
    display: none;
}

.profile-image-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f7fafc;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.profile-image-label:hover .profile-image-placeholder {
    border-color: #8A63D2;
    box-shadow: 0 12px 30px rgba(138, 99, 210, 0.3);
}

.placeholder-text {
    font-size: 2.5rem;
}

/* ===== FORM STYLING ===== */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    color: #4a5568;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.form-input {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    color: #4a5568;
    transition: all 0.3s ease;
    background: #fafafa;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
}

.form-input:focus {
    outline: none;
    border-color: #8A63D2;
    background: white;
    box-shadow: 0 0 0 3px rgba(138, 99, 210, 0.1);
    transform: translateY(-1px);
}

.form-input:hover {
    border-color: #cbd5e0;
    background: white;
}

/* ===== ERROR STYLING ===== */
.error-text {
    color: #e53e3e;
    font-size: 0.8rem;
    margin-top: 0.5rem;
    font-weight: 500;
}

/* ===== FORM ACTIONS ===== */
.form-actions {
    margin-top: 2rem;
    text-align: center;
}

.submit-button {
    background: linear-gradient(135deg, #8A63D2 0%, #764ba2 100%);
    color: white;
    font-weight: 700;
    padding: 1rem 2.5rem;
    border: none;
    border-radius: 25px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(138, 99, 210, 0.3);
    font-family: 'Poppins', sans-serif;
}

.submit-button:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(138, 99, 210, 0.4);
}

.submit-button:active {
    transform: translateY(0);
    box-shadow: 0 6px 15px rgba(138, 99, 210, 0.3);
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 768px) {
    .edit-profile-container {
        padding: 1rem 0.5rem;
    }
    
    .edit-profile-wrapper {
        margin: 0;
        border-radius: 15px;
        max-width: 100%;
    }
    
    .edit-profile-title {
        font-size: 1.5rem;
        padding: 1.5rem 1.5rem 1rem 1.5rem;
    }
    
    .edit-profile-form-container {
        padding: 1.5rem;
    }
    
    .profile-image-preview {
        width: 100px;
        height: 100px;
    }
    
    .form-input {
        padding: 0.75rem;
        font-size: 0.95rem;
    }
    
    .submit-button {
        padding: 0.875rem 2rem;
        font-size: 0.95rem;
        width: 100%;
        max-width: 250px;
    }
}

@media (max-width: 480px) {
    .edit-profile-container {
        padding: 0.5rem 0.25rem;
    }
    
    .edit-profile-wrapper {
        border-radius: 12px;
    }
    
    .edit-profile-title {
        font-size: 1.3rem;
    }
    
    .edit-profile-form-container {
        padding: 1rem;
    }
    
    .form-group {
        margin-bottom: 1.25rem;
    }
}

/* ===== ACCESSIBILITY IMPROVEMENTS ===== */
.form-input:focus {
    outline: 2px solid #8A63D2;
    outline-offset: 2px;
}

.submit-button:focus {
    outline: 2px solid #8A63D2;
    outline-offset: 2px;
}

/* ===== LOADING STATE ===== */
.submit-button.loading {
    position: relative;
    color: transparent;
}

.submit-button.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid transparent;
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endsection