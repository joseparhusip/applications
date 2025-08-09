<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desainer T-shirt 1811 (3D)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
            --gradient-primary: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            --background-gradient: linear-gradient(135deg, #f0f2f5 0%, #e0e5ec 100%);
            --text-dark: #333;
            --text-light: #fff;
            --shadow-light: 0 5px 20px rgba(0, 0, 0, 0.1);
            --shadow-heavy: 0 10px 30px rgba(0, 0, 0, 0.2);
            --border-color: #e0e0e0;
            --button-primary: var(--gradient-primary);
        }
        body {
            background: var(--background-gradient);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
        }
        .custom-design-page {
            display: flex;
            width: 95%;
            max-width: 1500px;
            margin: 20px;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: var(--shadow-heavy);
            background-color: #fff;
        }
        .design-sidebar {
            width: 350px;
            background: #fff;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 25px;
            border-right: 1px solid var(--border-color);
            flex-shrink: 0;
        }
        .sidebar-header { text-align: center; padding-bottom: 20px; border-bottom: 1px solid var(--border-color); }
        .sidebar-logo {
            width: 80px; height: 80px; margin: 0 auto 15px; background: var(--gradient-primary);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: var(--text-light); font-weight: bold; font-size: 32px; box-shadow: 0 8px 25px rgba(106, 17, 203, 0.4);
        }
        .sidebar-header h2 {
            font-size: 26px; font-weight: 700; background: var(--gradient-primary);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 5px;
        }
        .sidebar-header p { font-size: 13px; color: #666; margin: 0; font-weight: 500; letter-spacing: 0.5px; }
        .design-section {
            background: #f8f9fa; border-radius: 15px; padding: 25px;
            box-shadow: var(--shadow-light); border: 1px solid #f0f0f0;
        }
        .design-section h3 {
            font-size: 18px; color: var(--text-dark); margin-bottom: 15px; font-weight: 600;
            display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #e9ecef; padding-bottom: 12px;
        }
        .color-options { display: grid; grid-template-columns: repeat(auto-fill, minmax(45px, 1fr)); gap: 12px; }
        .color-box {
            width: 45px; height: 45px; border-radius: 50%; border: 3px solid #e0e0e0;
            cursor: pointer; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1); position: relative;
        }
        .color-box:hover { transform: scale(1.1); border-color: var(--primary-color); box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3); }
        .color-box.active {
            border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(106, 17, 203, 0.2);
            transform: scale(1.15);
        }
        .upload-area { display: flex; flex-direction: column; gap: 15px; }
        .btn {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            padding: 15px 20px; border-radius: 12px; font-weight: 600; cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); font-size: 14px;
            border: none; width: 100%; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .btn-upload { background: #e3f2fd; color: #1976d2; border: 2px solid #90caf9; }
        .btn-upload:hover { background: #bbdefb; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(25, 118, 210, 0.3); }
        .btn-delete { background: #ffebee; color: #d32f2f; border: 2px solid #ef5350; }
        .btn-delete:hover { background: #ffcdd2; transform: translateY(-3px); color: #fff; box-shadow: 0 8px 20px rgba(211, 47, 47, 0.3); }
        .logo-size-slider {
            width: 100%; -webkit-appearance: none; height: 8px; background: #ddd;
            border-radius: 5px; outline: none; transition: opacity .2s;
        }
        .logo-size-slider::-webkit-slider-thumb {
            -webkit-appearance: none; appearance: none; width: 20px; height: 20px;
            border-radius: 50%; background: var(--gradient-primary); cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        .design-actions {
            margin-top: auto; display: flex; flex-direction: column;
            gap: 15px; padding-top: 25px; border-top: 1px solid var(--border-color);
        }
        .btn-save {
            background: var(--button-primary); color: var(--text-light);
            box-shadow: 0 10px 30px rgba(106, 17, 203, 0.4); font-size: 16px; padding: 18px;
        }
        .btn-save:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(106, 17, 203, 0.5); }
        .btn-reset { background: #e9ecef; color: #6c757d; border: 2px solid #ced4da; }
        .btn-reset:hover { background: #dee2e6; transform: translateY(-2px); }
        .btn-back {
            background: #f8f9fa; color: #6c757d; border: 2px solid #dee2e6; text-decoration: none;
            margin-bottom: 10px; display: flex; align-items: center; justify-content: center;
            padding: 12px; border-radius: 12px; transition: all 0.3s; font-size: 14px;
            box-shadow: var(--shadow-light); font-weight: 500;
        }
        .btn-back:hover { background: #e9ecef; transform: translateY(-2px); }
        .design-main-area {
            flex-grow: 1; display: flex; flex-direction: column; align-items: center;
            justify-content: center; padding: 40px; gap: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 50%, #f0f2f5 100%);
        }
        .tshirt-container { text-align: center; }
        .display-title {
            font-size: 24px; font-weight: 700; background: var(--gradient-primary);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 15px;
        }
        .tshirt-display {
            position: relative; width: 400px; height: 450px; display: flex; align-items: center;
            justify-content: center; background: #fff; border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15); padding: 20px; border: 2px solid var(--border-color);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .tshirt-display:hover { transform: translateY(-5px); box-shadow: 0 20px 50px rgba(0,0,0,0.25); }
        .tshirt-image {
            width: 100%; height: 100%;
            object-fit: contain;
            transition: all 0.3s ease;
        }
        .logo-overlay {
            position: absolute; width: 100px; height: 100px; object-fit: contain; cursor: move;
            z-index: 10; filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.3));
        }
        .logo-overlay.active { outline: 2px dashed var(--primary-color); }
        .tshirt-view-toggle { display: flex; gap: 15px; }
        .tshirt-view-toggle .btn {
            background: #f1f3f5; color: #495057; border: 1px solid #ced4da;
            padding: 10px 20px; font-weight: 500; font-size: 14px; box-shadow: none;
        }
        .tshirt-view-toggle .btn.active {
            background: var(--gradient-primary); color: var(--text-light);
            border-color: var(--primary-color); box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
        }
        .toast-message {
            position: fixed; top: 20px; right: 20px; padding: 15px 25px; border-radius: 12px; color: white;
            font-weight: 600; z-index: 1000; transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            box-shadow: var(--shadow-light); display: flex; align-items: center; gap: 10px;
        }
        .toast-message.show { transform: translateX(0); }
        .toast-message i { font-size: 20px; }
        .toast-success { background: linear-gradient(135deg, #4caf50, #2e7d32); }
        .toast-warning { background: linear-gradient(135deg, #ff9800, #ef6c00); }
        .toast-info { background: linear-gradient(135deg, #2196f3, #0d47a1); }
        .toast-error { background: linear-gradient(135deg, #f44336, #c62828); }

        @media (max-width: 1200px) {
            .custom-design-page { flex-direction: column; margin: 10px; }
            .design-sidebar { width: 100%; border-right: none; border-bottom: 1px solid var(--border-color); }
            .design-main-area { padding: 30px; }
            .tshirt-display { width: 90vw; max-width: 400px; height: auto; aspect-ratio: 1/1.1; }
        }
        @media (max-width: 768px) {
            .design-sidebar { padding: 20px; gap: 20px; }
            .sidebar-header h2 { font-size: 22px; }
            .design-section { padding: 20px; }
            .design-main-area { padding: 20px; }
            .display-title { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="custom-design-page">
        <div class="design-sidebar">
            <a href="/" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Home</a>
            <div class="sidebar-header">
                <div class="sidebar-logo">1811</div>
                <h2>Desainer T-shirt 1811</h2>
                <p>GOOD CLOTHES MADE FROM GOOD HAND</p>
            </div>
            
            <div class="design-section">
                <h3><i class="fas fa-palette"></i> Warna T-shirt</h3>
                <div class="color-options">
                    <div class="color-box active" style="background-color: #ffffff;" data-front-src="assets/images/shirts/white-front.png" data-back-src="assets/images/shirts/white-back.png"></div>
                    <div class="color-box" style="background-color: #2c2c2c;" data-front-src="assets/images/shirts/black-front.png" data-back-src="assets/images/shirts/black-back.png"></div>
                    <div class="color-box" style="background-color: #d32f2f;" data-front-src="assets/images/shirts/red-front.png" data-back-src="assets/images/shirts/red-back.png"></div>
                    <div class="color-box" style="background-color: #1976d2;" data-front-src="assets/images/shirts/blue-front.png" data-back-src="assets/images/shirts/blue-back.png"></div>
                    <div class="color-box" style="background-color: #388e3c;" data-front-src="assets/images/shirts/green-front.png" data-back-src="assets/images/shirts/green-back.png"></div>
                    <div class="color-box" style="background-color: #fbc02d;" data-front-src="assets/images/shirts/yellow-front.png" data-back-src="assets/images/shirts/yellow-back.png"></div>
                </div>
            </div>

            <div class="design-section">
                <h3><i class="fas fa-upload"></i> Kelola Logo</h3>
                <div class="upload-area">
                    <input type="file" id="logoUpload" accept="image/*" style="display: none;">
                    <button class="btn btn-upload" onclick="document.getElementById('logoUpload').click()"><i class="fas fa-image"></i> Pilih Gambar/Logo</button>
                    <button class="btn btn-delete" onclick="deleteLogo()"><i class="fas fa-trash-alt"></i> Hapus Logo</button>
                </div>
            </div>

            <div class="design-section">
                <h3><i class="fas fa-expand-alt"></i> Ukuran Logo</h3>
                <input type="range" id="logoSizeSlider" class="logo-size-slider" min="50" max="200" value="100">
            </div>

            <div class="design-actions">
                <button class="btn btn-save" onclick="saveDesign()"><i class="fas fa-download"></i> SIMPAN DESIGN</button>
                <button class="btn btn-reset" onclick="resetAll()"><i class="fas fa-sync-alt"></i> Reset Semua</button>
            </div>
        </div>

        <div class="design-main-area">
            <div class="tshirt-view-toggle">
                <button class="btn active" id="viewFrontBtn">Tampak Depan</button>
                <button class="btn" id="viewBackBtn">Tampak Belakang</button>
            </div>

            <div class="tshirt-container" id="tshirtWorkspace">
                <div class="tshirt-display">
                     <img src="assets/images/shirts/white-front.png" class="tshirt-image" id="tshirtImage" alt="T-shirt Mockup">
                    <img id="logoOverlay" src="" alt="Logo" class="logo-overlay" style="display: none;">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
    // --- ## PERUBAHAN BESAR PADA LOGIKA JAVASCRIPT ## ---

    // Global state
    let currentLogoSrc = '';
    let isDragging = false;
    let activeLogo = null;
    let currentView = 'front';
    let currentFrontSrc = 'assets/images/shirts/white-front.png';
    let currentBackSrc = 'assets/images/shirts/white-back.png';

    let logoPositions = {
        front: { top: '45%', left: '50%', size: '100', transform: 'translate(-50%, -50%)' },
        back: { top: '45%', left: '50%', size: '100', transform: 'translate(-50%, -50%)' }
    };

    // --- Core Functions ---
    document.addEventListener('DOMContentLoaded', function() {
        initializeDesigner();
    });

    function initializeDesigner() {
        document.querySelectorAll('.color-box').forEach(box => {
            box.addEventListener('click', () => selectColor(box));
        });
        document.getElementById('logoUpload').addEventListener('change', handleLogoUpload);
        document.getElementById('logoSizeSlider').addEventListener('input', (e) => updateLogoSize(e.target.value));
        document.getElementById('viewFrontBtn').addEventListener('click', () => toggleView('front'));
        document.getElementById('viewBackBtn').addEventListener('click', () => toggleView('back'));
        document.addEventListener('mousedown', startDrag);
        document.addEventListener('mousemove', drag);
        document.addEventListener('mouseup', stopDrag);
        document.addEventListener('mouseleave', stopDrag);
        
        // Inisialisasi posisi dan ukuran logo
        updateLogoSize(logoPositions.front.size);
        applyLogoStyle();
    }

    // --- Color Selection ---
    function selectColor(colorBox) {
        document.querySelectorAll('.color-box').forEach(box => box.classList.remove('active'));
        colorBox.classList.add('active');
        
        currentFrontSrc = colorBox.dataset.frontSrc;
        currentBackSrc = colorBox.dataset.backSrc;
        
        changeTshirtImage();
    }

    function changeTshirtImage() {
        const tshirtImage = document.getElementById('tshirtImage');
        tshirtImage.src = currentView === 'front' ? currentFrontSrc : currentBackSrc;
    }

    // --- T-shirt View Toggle ---
    function toggleView(view) {
        currentView = view;
        document.getElementById('viewFrontBtn').classList.toggle('active', view === 'front');
        document.getElementById('viewBackBtn').classList.toggle('active', view === 'back');
        
        changeTshirtImage();
        applyLogoStyle(); // Terapkan posisi & ukuran logo yang sesuai untuk view ini
    }

    // --- Logo Upload and Deletion ---
    function handleLogoUpload(event) {
        const file = event.target.files[0];
        if (!file || !file.type.startsWith('image/')) {
            showMessage('❌ Mohon pilih file gambar yang valid!', 'error');
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            currentLogoSrc = e.target.result;
            const logo = document.getElementById('logoOverlay');
            logo.src = currentLogoSrc;
            logo.style.display = 'block';
            showMessage('✅ Logo berhasil diupload! Anda bisa menggeser dan mengubah ukurannya.', 'success');
        };
        reader.readAsDataURL(file);
    }

    function deleteLogo() {
        currentLogoSrc = '';
        document.getElementById('logoOverlay').style.display = 'none';
        document.getElementById('logoUpload').value = '';
        showMessage('✅ Logo berhasil dihapus.', 'success');
    }

    // --- Logo Sizing and Positioning ---
    function updateLogoSize(size) {
        document.getElementById('logoOverlay').style.width = `${size}px`;
        logoPositions[currentView].size = size;
    }

    function applyLogoStyle() {
        const logo = document.getElementById('logoOverlay');
        const position = logoPositions[currentView];
        logo.style.top = position.top;
        logo.style.left = position.left;
        logo.style.transform = position.transform;
        
        const sizeSlider = document.getElementById('logoSizeSlider');
        sizeSlider.value = position.size;
        updateLogoSize(position.size);
    }

    // --- Drag and Drop Logic ---
    function startDrag(e) {
        if (e.target.id === 'logoOverlay' && currentLogoSrc) {
            isDragging = true;
            activeLogo = e.target;
            activeLogo.classList.add('active');
            
            const containerRect = activeLogo.parentElement.getBoundingClientRect();
            activeLogo.offset = {
                x: e.clientX - (activeLogo.getBoundingClientRect().left - containerRect.left),
                y: e.clientY - (activeLogo.getBoundingClientRect().top - containerRect.top)
            };
            e.preventDefault();
        }
    }

    function drag(e) {
        if (!isDragging || !activeLogo) return;
        const container = activeLogo.parentElement;
        const containerRect = container.getBoundingClientRect();

        let newLeft = e.clientX - containerRect.left - activeLogo.offset.x;
        let newTop = e.clientY - containerRect.top - activeLogo.offset.y;

        newLeft = Math.max(0, Math.min(newLeft, containerRect.width - activeLogo.offsetWidth));
        newTop = Math.max(0, Math.min(newTop, containerRect.height - activeLogo.offsetHeight));

        const leftPercent = (newLeft / containerRect.width) * 100;
        const topPercent = (newTop / containerRect.height) * 100;

        activeLogo.style.left = `${leftPercent}%`;
        activeLogo.style.top = `${topPercent}%`;
        activeLogo.style.transform = `none`; // Hapus transform saat drag
        
        logoPositions[currentView].left = `${leftPercent}%`;
        logoPositions[currentView].top = `${topPercent}%`;
        logoPositions[currentView].transform = 'none';
    }

    function stopDrag() {
        if (activeLogo) activeLogo.classList.remove('active');
        isDragging = false;
        activeLogo = null;
    }

    // --- General Actions ---
    function resetAll() {
        selectColor(document.querySelector('.color-box'));
        deleteLogo();
        logoPositions = {
            front: { top: '45%', left: '50%', size: '100', transform: 'translate(-50%, -50%)' },
            back: { top: '45%', left: '50%', size: '100', transform: 'translate(-50%, -50%)' }
        };
        toggleView('front');
        showMessage('🔄 Semua design telah di-reset!', 'info');
    }

    function saveDesign() {
        const workspace = document.getElementById('tshirtWorkspace');
        // Hilangkan outline logo saat menyimpan
        const activeOutline = workspace.querySelector('.logo-overlay.active');
        if (activeOutline) activeOutline.classList.remove('active');

        html2canvas(workspace, { backgroundColor: null, useCORS: true }).then(canvas => {
            const link = document.createElement('a');
            link.download = `design-tshirt-1811-${currentView}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
            showMessage('💾 Design berhasil disimpan!', 'success');
        }).catch(error => {
            console.error('Error saving design:', error);
            showMessage('Gagal menyimpan design. Coba lagi.', 'error');
        });
    }

    // --- Utility Functions ---
    function showMessage(message, type) {
        const toast = document.createElement('div');
        toast.className = `toast-message toast-${type}`;
        const icon = type === 'success' ? 'fa-check-circle' : type === 'warning' ? 'fa-exclamation-triangle' : type === 'info' ? 'fa-info-circle' : 'fa-times-circle';
        toast.innerHTML = `<i class="fas ${icon}"></i><span>${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => document.body.removeChild(toast), 500);
        }, 4000);
    }
    </script>
</body>
</html>