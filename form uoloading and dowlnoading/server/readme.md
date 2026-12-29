CREATE TABLE `dental_consent_forms` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `consent_date` DATE NOT NULL,
  `patient_id` VARCHAR(50) DEFAULT NULL,
  `patient_name` VARCHAR(150) NOT NULL,
  `patient_age` INT NOT NULL,
  `doctor_name` VARCHAR(150) NOT NULL,
  `dental_procedure` VARCHAR(255) NOT NULL,
  `tooth_area` VARCHAR(150) NOT NULL,
  `medical_history` TEXT DEFAULT NULL,
  `patient_full_name` VARCHAR(150) NOT NULL,
  `signature_text` VARCHAR(150) NOT NULL,
  `uploaded_file_path` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


deployment id:

AKfycbwg0Z9TBgVBYc5O1vNVzMww9x29po0LD67m3yBal1kMT0WLZWO9mwKYW9KMQqdOZGqG

web app url:
https://script.google.com/macros/s/AKfycbwg0Z9TBgVBYc5O1vNVzMww9x29po0LD67m3yBal1kMT0WLZWO9mwKYW9KMQqdOZGqG/exec












<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
require 'db.php'; // Uses $pdo from db.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer from C:\VARSHINI\form uoloading and dowlnoading\PHPMailer\src\
$phpmailerBase = file_exists(__DIR__ . '/../PHPMailer/src/PHPMailer.php')
    ? __DIR__ . '/../PHPMailer/src/'
    : __DIR__ . '/PHPMailer/src/';

require $phpmailerBase . 'Exception.php';
require $phpmailerBase . 'PHPMailer.php';
require $phpmailerBase . 'SMTP.php';

// Your deployed Google Apps Script Web App URL
$GOOGLE_SCRIPT_URL = "https://script.google.com/macros/s/AKfycbwg0Z9TBgVBYc5O1vNVzMww9x29po0LD67m3yBal1kMT0WLZWO9mwKYW9KMQqdOZGqG/exec";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consent_date      = $_POST['consent_date'] ?? date('Y-m-d');
    $patient_id        = trim($_POST['patient_id'] ?? '');
    $patient_name      = trim($_POST['patient_name'] ?? '');
    $patient_age       = intval($_POST['patient_age'] ?? 0);
    $doctor_name       = trim($_POST['doctor_name'] ?? '');
    $dental_procedure  = trim($_POST['dental_procedure'] ?? '');
    $tooth_area        = trim($_POST['tooth_area'] ?? '');
    $medical_history   = trim($_POST['medical_history'] ?? 'None');
    $patient_full_name = trim($_POST['patient_full_name'] ?? '');
    $signature_text    = trim($_POST['signature_text'] ?? '');
    $timestamp         = date('Y-m-d H:i:s');

    // 1. Handle File Upload (Signed PDF/Image)
    $uploaded_file_path = "";
    $uploaded_file_url  = "";
    $file_base64        = "";
    $file_name          = "";
    $file_mime          = "";

    if (!empty($_FILES['signed_file']['name'])) {
        $upload_dir = "uploads/consent_forms/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $ext = pathinfo($_FILES['signed_file']['name'], PATHINFO_EXTENSION);
        $safe_name = "consent_" . preg_replace('/[^a-zA-Z0-9]/', '_', $patient_name) . "_" . time() . "." . $ext;
        $target_path = $upload_dir . $safe_name;

        if (move_uploaded_file($_FILES['signed_file']['tmp_name'], $target_path)) {
            $uploaded_file_path = $target_path;
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
            $base_dir = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
            $uploaded_file_url = $protocol . $_SERVER['HTTP_HOST'] . $base_dir . "/" . $target_path;

            if (filesize($target_path) <= 5 * 1024 * 1024) {
                $file_base64 = base64_encode(file_get_contents($target_path));
                $file_name   = $safe_name;
                $file_mime   = mime_content_type($target_path) ?: 'application/octet-stream';
            }
        }
    }

    // 2. Save to MySQL Database (PDO)
    $stmt = $pdo->prepare("INSERT INTO dental_consent_forms 
        (consent_date, patient_id, patient_name, patient_age, doctor_name, dental_procedure, tooth_area, medical_history, patient_full_name, signature_text, uploaded_file_path, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $consent_date,
        $patient_id,
        $patient_name,
        $patient_age,
        $doctor_name,
        $dental_procedure,
        $tooth_area,
        $medical_history,
        $patient_full_name,
        $signature_text,
        $uploaded_file_path,
        $timestamp
    ]);

    // 3. Sync to Google Sheets
    if (!empty($GOOGLE_SCRIPT_URL) && strpos($GOOGLE_SCRIPT_URL, 'script.google.com') !== false && function_exists('curl_init')) {
        $payload = [
            "form_type"         => "consent_form",
            "Timestamp"         => $timestamp,
            "Consent Date"      => $consent_date,
            "Patient ID"        => $patient_id,
            "Patient Name"      => $patient_name,
            "Age"               => $patient_age,
            "Doctor Name"       => $doctor_name,
            "Procedure"         => $dental_procedure,
            "Tooth / Area"      => $tooth_area,
            "Medical History"   => $medical_history,
            "Patient Full Name" => $patient_full_name,
            "Signature"         => $signature_text,
            "Uploaded File"     => $uploaded_file_url ?: $uploaded_file_path,
            "file_base64"       => $file_base64,
            "file_name"         => $file_name,
            "file_mime"         => $file_mime
        ];

        $ch = curl_init($GOOGLE_SCRIPT_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_exec($ch);
        curl_close($ch);
    }

    // 4. Send Email via PHPMailer Gmail SMTP

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        // $mail->Host       = 'https://gmail.com';
            $mail->Host       = 'smtp' . '.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'premkumarnov2026@gmail.com';
        $mail->Password   = 'jepfjhhmhhzriwfe';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true
            ]
        ];

        $mail->setFrom('premkumarnov2026@gmail.com', "Prem's Dental Care");
        $mail->addAddress('premkumarnov2026@gmail.com');

        if (!empty($uploaded_file_path) && file_exists($uploaded_file_path)) {
            $mail->addAttachment($uploaded_file_path);
        }

        $mail->isHTML(true);
        $mail->Subject = "New Dental Consent Form - " . htmlspecialchars($patient_name) . " (" . $consent_date . ")";
        $mail->Body    = "
            <h2 style='color:#0f4c81;'>Prem's Dental Care - Consent Form Submission</h2>
            <table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse; font-family:Arial, sans-serif;'>
                <tr><td><strong>Date</strong></td><td>{$consent_date}</td></tr>
                <tr><td><strong>Patient ID</strong></td><td>" . htmlspecialchars($patient_id) . "</td></tr>
                <tr><td><strong>Patient Name</strong></td><td>" . htmlspecialchars($patient_name) . " (Age: {$patient_age})</td></tr>
                <tr><td><strong>Doctor</strong></td><td>Dr. " . htmlspecialchars($doctor_name) . "</td></tr>
                <tr><td><strong>Procedure</strong></td><td>" . htmlspecialchars($dental_procedure) . "</td></tr>
                <tr><td><strong>Tooth / Area</strong></td><td>" . htmlspecialchars($tooth_area) . "</td></tr>
                <tr><td><strong>Medical History / Allergies</strong></td><td>" . nl2br(htmlspecialchars($medical_history)) . "</td></tr>
                <tr><td><strong>Signed By</strong></td><td>" . htmlspecialchars($patient_full_name) . " (" . htmlspecialchars($signature_text) . ")</td></tr>
                <tr><td><strong>Submitted At</strong></td><td>{$timestamp}</td></tr>
            </table>
        ";
        $mail->AltBody = "New Dental Consent Form\nDate: $consent_date\nPatient: $patient_name (Age: $patient_age)\nDoctor: Dr. $doctor_name\nProcedure: $dental_procedure\nTooth/Area: $tooth_area\nMedical History: $medical_history\nSigned By: $patient_full_name ($signature_text)";

        $mail->send();
    } catch (Exception $e) {
        die("PHPMailer Error: " . $mail->ErrorInfo);
    }
}

?>













 // 1. Handle File Upload (Signed PDF/Image)
    $uploaded_file_path = "";
    $uploaded_file_url  = "";
    $file_base64        = "";
    $file_name          = "";
    $file_mime          = "";


    if (!empty($_FILES['signed_file']['name'])) {
        $upload_dir = "uploads/consent_forms/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $ext = pathinfo($_FILES['signed_file']['name'], PATHINFO_EXTENSION);
        $safe_name = "consent_" . preg_replace('/[^a-zA-Z0-9]/', '_', $patient_name) . "_" . time() . "." . $ext;
        $target_path = $upload_dir . $safe_name;

        if (move_uploaded_file($_FILES['signed_file']['tmp_name'], $target_path)) {
            $uploaded_file_path = $target_path;
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
            $base_dir = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
            $uploaded_file_url = $protocol . $_SERVER['HTTP_HOST'] . $base_dir . "/" . $target_path;

            if (filesize($target_path) <= 5 * 1024 * 1024) {
                $mime_map = [
                    'pdf'  => 'application/pdf',
                    'jpg'  => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'png'  => 'image/png'
                ];
                $file_base64 = base64_encode(file_get_contents($target_path));
                $file_name   = $safe_name;
                $file_mime   = $mime_map[strtolower($ext)] ?? 'application/octet-stream';
            }
        }
    }