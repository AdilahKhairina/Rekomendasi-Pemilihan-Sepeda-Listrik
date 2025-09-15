<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Sepeda Listrik</title>

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets4/style.css">
    <link rel="stylesheet" href="/assets/sweetalert2.min.css">

    <meta name="token" content="{{ csrf_token() }}">

    <style>
        body {
            background: #fffdfd;
            font-family: 'Segoe UI', sans-serif;
        }
        .text-pink { color: #ff5e9c !important; }
        .bg-pink { background-color: #ff5e9c !important; color: white; }
        .btn-pink {
            background-color: #ff5e9c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s ease;
        }
        .btn-pink:hover {
            background-color: #ff77ac;
            box-shadow: 0 0 12px rgba(255, 94, 156, 0.4);
        }
        .card-slider {
            border-radius: 16px;
            padding: 16px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }
        .spinner {
            width: 56px; height: 56px;
            display: grid;
            border: 4.5px solid transparent;
            border-radius: 50%;
            border-color: #ffff transparent;
            animation: spin 1s linear infinite;
        }
        .spinner::before {
            content: "";
            grid-area: 1/1;
            margin: 2.2px;
            border: inherit;
            border-radius: 50%;
            border-color: #ff5e9c transparent;
            animation: spin 0.5s reverse infinite linear;
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .card-spinner {
            position: fixed;
            top: 50vh;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10000;
            background-color: rgba(0, 0, 0, 0.2);
            padding: 75px 150px;
        }
        .logo-icon {
            background-color: #ff5e9c;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s ease;
        }
        .logo-icon:hover {
            box-shadow: 0 0 10px rgba(255, 94, 156, 0.6);
            transform: scale(1.1);
        }
 
.tooltip-slide {
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
    display: inline-block;
    visibility: hidden;
}

.tooltip-slide.show {
    opacity: 1;
    visibility: visible;
}
    .slider-wrapper {
    position: relative;
    padding: 0 8px; /* beri sedikit ruang biar track gak kepotong */
}

.slider-wrapper input[type="range"] {
    width: 100%;
    accent-color: #e83e8c;
    margin: 0; /* hilangkan margin bawaan */
    padding: 0;
    background: none; /* biarkan browser styling default (atau ubah sesuai selera) */
}

/* Angka di bawah slider */
.slider-values {
    display: grid;
    grid-template-columns: repeat(10, 1fr);
    font-size: 0.75rem;
    margin-top: 4px;
    color: #6c757d;
    padding: 0 8px;
}

.slider-values span {
    text-align: center;
    position: relative;
}

.card-slider .card {
    min-height: 150%;
    border-radius: 16px;
}

@media (max-width: 768px) {
    .card-slider {
        padding: 16px 8px;
    }
}

</style>

    

    <script>
        const loader = `
            <div class="card d-flex justify-content-center align-items-center card-spinner">
                <div class="spinner" style="position:relative;z-index: 101;"></div>
            </div>`;
        const csrfToken = document.querySelector("meta[name='token']").getAttribute('content');
    </script>
</head>

<body>
    <!-- Spinner -->
    <div id="spinner"></div>

    <!-- GitHub Corner -->
    <a href="#" class="github-corner" aria-label="View source on GitHub">
        <svg width="86" height="82" viewBox="0 0 86 82" fill="none">
            <path d="M85.346.362h-85l85 81.175V.362z" fill="#ff5e9c" />
        </svg>
    </a>

    <!-- HEADER GLOBAL -->
    <div class="py-4 px-3 text-center">
        <div class="mx-auto" style="max-width: 850px;">
            <h1 class="d-flex justify-content-center align-items-center gap-2 fw-bold text-pink mb-3">
                <span class="logo-icon"><i class="bi bi-lightning-fill"></i></span>
                Sepeda Listrik
            </h1>
            <p class="text-muted mb-2 fs-5">Silakan pilih kriteria sepeda listrik yang Anda inginkan dengan mengatur setiap slider di bawah ini.</p>
            <span 
                class="badge bg-light text-dark px-3 py-2 rounded-pill shadow-sm" 
                style="font-size: 14px;" 
                data-bs-toggle="tooltip" 
                data-bs-placement="top" 
                title="Gunakan slider untuk menyesuaikan prioritas Anda terhadap kriteria sepeda listrik.">
                <i class="bi bi-info-circle text-pink me-1"></i> Petunjuk Penggunaan
            </span>
        </div>
    </div>
   
        <div class="card card-slider mx-auto m shadow-sm border-0" style="max-width: 950px;">
            <div class="card-body p-4">
        
                <main id="render-page" class="row g-3 justify-content-center">
</main>
            </div>
        </div>
  

    <!-- MODAL -->
    <div class="modal fade" id="modal-rekomendasi" tabindex="-1" aria-labelledby="modalRekomendasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-pink">
                    <h5 class="modal-title" id="modalRekomendasiLabel">Rekomendasi Sepeda Listrik</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="rangking">
                    <!-- Hasil akan muncul di sini -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS SCRIPTS -->
    <script src="/assets4/jquery.js"></script>
    <script src="/assets4/script.js"></script>
    <script src="/assets/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
</body>

</html>
