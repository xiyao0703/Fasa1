<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fasa1_db");
if ($conn->connect_error) {
    die("Sambungan pangkalan data gagal: " . $conn->connect_error);
}

$data = ['nama' => '', 'no_kp' => '', 'emel' => ''];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']); 

$source = $_GET['source'] ?? 'session';

if ($source === 'session') {
    if (isset($_SESSION['form_data'])) {
        $data = $_SESSION['form_data'];
    }
} elseif ($source === 'cookies') {
    if (isset($_COOKIE['form_data'])) {
        $data = json_decode($_COOKIE['form_data'], true) ?? $data;
    }
} elseif ($source === 'mysql') {
    $result = $conn->query("SELECT nama, no_kp, emel FROM permohonan WHERE id = 1");
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan - Fasa 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <!-- 3 button -->
            <div class="d-flex justify-content-between mb-4">
                <a href=" " class="btn btn-primary w-100 me-2">Session</a >
                <a href="index.php?source=cookies" class="btn btn-warning w-100 me-2">Cookies</a >
                <a href="index.php?source=mysql" class="btn btn-success w-100">MySQL</a >
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Borang Permohonan (Sumber: <?= strtoupper(htmlspecialchars($source)) ?>)</h4>
                </div>
                <div class="card-body">
                    
                    <?php if (isset($_GET['status']) && $_GET['status'] === 'berjaya'): ?>
                        <div class="alert alert-success">Data berjaya disimpan ke dalam Session, Cookies & MySQL!</div>
                    <?php endif; ?>

                    <form action="proses.php" method="POST" novalidate>
                        
                        <!--  Nama Penuh -->
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-bold">Nama Penuh <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" 
                                   id="nama" name="nama" value="<?= htmlspecialchars($data['nama'] ?? '') ?>">
                            <?php if (isset($errors['nama'])): ?>
                                <div class="invalid-feedback d-block"><?= $errors['nama'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Nombor Kad Pengenalan -->
                        <div class="mb-3">
                            <label for="no_kp" class="form-label fw-bold">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= isset($errors['no_kp']) ? 'is-invalid' : '' ?>" 
                                   id="no_kp" name="no_kp" maxlength="12" value="<?= htmlspecialchars($data['no_kp'] ?? '') ?>">
                            <?php if (isset($errors['no_kp'])): ?>
                                <div class="invalid-feedback d-block"><?= $errors['no_kp'] ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- E-mel -->
                        <div class="mb-3">
                            <label for="emel" class="form-label fw-bold">Alamat E-mel <span class="text-danger">*</span></label>
                            <input type="email" class="form-control <?= isset($errors['emel']) ? 'is-invalid' : '' ?>" 
                                   id="emel" name="emel" value="<?= htmlspecialchars($data['emel'] ?? '') ?>">
                            <?php if (isset($errors['emel'])): ?>
                                <div class="invalid-feedback d-block"><?= $errors['emel'] ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Simpan Data</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>