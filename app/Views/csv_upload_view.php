<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload CSV - App Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .upload-container {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .upload-area {
            border: 2px dashed #007bff;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background: #fff;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #0056b3;
            background: #f8f9ff;
        }
        .upload-area.dragover {
            border-color: #28a745;
            background: #f0fff0;
        }
        .file-info {
            margin-top: 15px;
            padding: 10px;
            background: #e7f3ff;
            border-radius: 5px;
            display: none;
        }
        .progress {
            margin-top: 20px;
            display: none;
        }
        .requirements {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .requirements h5 {
            color: #856404;
            margin-bottom: 10px;
        }
        .requirements ul {
            margin-bottom: 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="upload-container">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-cloud-upload-alt"></i> Upload CSV - App Reviews
                    </h2>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="/svc">SVC Analysis</a></li>
                            <li class="breadcrumb-item active">Upload CSV</li>
                        </ol>
                    </nav>

                    <!-- Requirements -->
                    <div class="requirements">
                        <h5><i class="fas fa-info-circle"></i> Persyaratan File CSV:</h5>
                        <ul>
                            <li>File harus berformat CSV (.csv)</li>
                            <li>Ukuran file maksimal 800MB</li>
                            <li>Harus memiliki header dengan nama kolom yang sesuai</li>
                            <li>Header yang dibutuhkan: reviewId, userName, userImage, content, score, thumbsUpCount, reviewCreatedVersion, at, replyContent, repliedAt, appVersion, sortOrder, appId</li>
                        </ul>
                    </div>

                    <!-- Alert Messages -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Upload Form -->
                    <form action="/csv-upload/process" method="post" enctype="multipart/form-data" id="uploadForm">
                        <?= csrf_field() ?>
                        
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                            <h5>Klik atau drag file CSV ke sini</h5>
                            <p class="text-muted">Format file: .csv, Maksimal: 800MB</p>
                            <input type="file" name="csv_file" id="csvFile" accept=".csv" style="display: none;">
                        </div>

                        <div class="file-info" id="fileInfo">
                            <strong>File dipilih:</strong> <span id="fileName"></span><br>
                            <strong>Ukuran:</strong> <span id="fileSize"></span>
                        </div>

                        <div class="progress" id="progressBar">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" style="width: 0%"></div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg" id="uploadBtn" disabled>
                                <i class="fas fa-upload"></i> Upload CSV
                            </button>
                            <a href="/csv-upload/download-template" class="btn btn-outline-secondary">
                                <i class="fas fa-download"></i> Download Template CSV
                            </a>
                        </div>
                    </form>

                    <!-- Back Button -->
                    <div class="text-center mt-4">
                        <a href="/svc" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Kembali ke SVC Analysis
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('uploadArea');
            const csvFile = document.getElementById('csvFile');
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const uploadBtn = document.getElementById('uploadBtn');
            const uploadForm = document.getElementById('uploadForm');
            const progressBar = document.getElementById('progressBar');

            // Klik area upload
            uploadArea.addEventListener('click', function() {
                csvFile.click();
            });

            // Drag and drop
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0 && files[0].name.endsWith('.csv')) {
                    csvFile.files = files;
                    handleFileSelect(files[0]);
                } else {
                    alert('File harus berformat CSV');
                }
            });

            // File input change
            csvFile.addEventListener('change', function(e) {
                if (e.target.files.length > 0) {
                    handleFileSelect(e.target.files[0]);
                }
            });

            function handleFileSelect(file) {
                if (file.size > 10 * 1024 * 1024) { // 800MB
                    alert('File terlalu besar. Maksimal 800MB');
                    csvFile.value = '';
                    return;
                }

                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileInfo.style.display = 'block';
                uploadBtn.disabled = false;
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Form submit
            uploadForm.addEventListener('submit', function(e) {
                if (!csvFile.files.length) {
                    e.preventDefault();
                    alert('Pilih file CSV terlebih dahulu');
                    return;
                }

                // Tampilkan progress bar
                progressBar.style.display = 'block';
                
                // Simulasi progress
                let progress = 0;
                const progressInterval = setInterval(function() {
                    progress += Math.random() * 30;
                    if (progress > 90) progress = 90;
                    progressBar.querySelector('.progress-bar').style.width = progress + '%';
                }, 500);

                // Setelah submit selesai, clear interval
                setTimeout(function() {
                    clearInterval(progressInterval);
                    progressBar.querySelector('.progress-bar').style.width = '100%';
                }, 2000);
            });
        });
    </script>
</body>
</html>