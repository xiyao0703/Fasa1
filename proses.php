<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fasa1_db");
if ($conn->connect_error) {
    die("Sambungan pangkalan data gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $no_kp = trim($_POST['no_kp'] ?? '');
    $emel  = trim($_POST['emel'] ?? '');

    $formData = [
        'nama'  => $nama,
        'no_kp' => $no_kp,
        'emel'  => $emel
    ];

    $errors = [];

    if ($nama === '') {
        $errors['nama'] = "Sila isi nama penuh";
    }

    if ($no_kp === '') {
        $errors['no_kp'] = "Sila isi nombor kad pengenalan";
    } elseif (!ctype_digit($no_kp)) {
        $errors['no_kp'] = "Nombor kad pengenalan mestilah angka semata-mata";
    } elseif (strlen($no_kp) !== 12) {
        $errors['no_kp'] = "Nombor kad pengenalan mestilah 12 digit";
    }

    if ($emel === '' || !filter_var($emel, FILTER_VALIDATE_EMAIL)) {
        $errors['emel'] = "E-mel anda tidak lengkap";
    }

    if (!empty($errors)) {
        $_SESSION['form_data'] = $formData;
        $_SESSION['errors'] = $errors;
        header("Location: index.php?source=session");
        exit();
    }

    $_SESSION['form_data'] = $formData;

    setcookie('form_data', json_encode($formData), time() + 120, "/");

    $check = $conn->query("SELECT id FROM permohonan WHERE id = 1");
    if ($check && $check->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE permohonan SET nama = ?, no_kp = ?, emel = ? WHERE id = 1");
        $stmt->bind_param("sss", $nama, $no_kp, $emel);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO permohonan (id, nama, no_kp, emel) VALUES (1, ?, ?, ?)");
        $stmt->bind_param("sss", $nama, $no_kp, $emel);
        $stmt->execute();
    }

    header("Location: index.php?source=session&status=berjaya");
    exit();
} else {
    header("Location: index.php");
    exit();
}