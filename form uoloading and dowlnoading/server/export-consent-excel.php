<?php
require 'db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Prems-Dental-Consent-Records-' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

fputcsv($output, [
    'ID', 'Consent Date', 'Patient ID', 'Patient Name', 'Age',
    'Doctor Name', 'Procedure', 'Tooth / Area',
    'Medical History & Allergies', 'Patient Full Name',
    'Signature', 'Uploaded File', 'Submitted Timestamp'
]);

$result = $conn->query("SELECT * FROM dental_consent_forms ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['consent_date'],
        $row['patient_id'],
        $row['patient_name'],
        $row['patient_age'],
        $row['doctor_name'],
        $row['dental_procedure'],
        $row['tooth_area'],
        $row['medical_history'],
        $row['patient_full_name'],
        $row['signature_text'],
        $row['uploaded_file_path'],
        $row['created_at']
    ]);
}

fclose($output);
exit();
?>
