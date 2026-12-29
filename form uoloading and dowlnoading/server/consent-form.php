<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Consent Form - Prem's Dental Care</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f7fa;
      color: #1f2937;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 820px;
      margin: 0 auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      border-top: 5px solid #0f4c81;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      border-bottom: 2px solid #e5e7eb;
      padding-bottom: 15px;
      margin-bottom: 20px;
    }
    .clinic-title h1 {
      margin: 0;
      color: #0f4c81;
      font-size: 24px;
      text-transform: uppercase;
    }
    .clinic-title p {
      margin: 4px 0 0;
      color: #6b7280;
      font-size: 13px;
    }
    .action-btns {
      display: flex;
      gap: 10px;
    }
    .btn {
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }
    .btn-download {
      background-color: #0f4c81;
      color: #ffffff;
    }
    .btn-submit {
      background-color: #0f4c81;
      color: #ffffff;
      width: 100%;
      padding: 14px;
      font-size: 16px;
      margin-top: 15px;
    }
    .btn:hover {
      opacity: 0.92;
    }
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 16px;
    }
    .form-group {
      display: flex;
      flex-direction: column;
    }
    .form-group.full-width {
      grid-column: span 2;
    }
    label {
      font-weight: 600;
      font-size: 13.5px;
      margin-bottom: 6px;
      color: #111827;
    }
    input, textarea {
      padding: 10px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 14px;
      font-family: inherit;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: #0f4c81;
    }
    .clauses-box {
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      padding: 16px;
      border-radius: 6px;
      margin: 18px 0;
      font-size: 13.5px;
      line-height: 1.55;
    }
    .clauses-box p {
      margin: 0 0 10px;
    }
    .clauses-box p:last-child {
      margin-bottom: 0;
    }
    .checkbox-agree {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-top: 12px;
      font-weight: 600;
      color: #0f4c81;
    }
    .alert {
      padding: 12px 16px;
      border-radius: 6px;
      margin-bottom: 18px;
      font-weight: 600;
    }
    .alert-success {
      background: #dcfce7;
      color: #166534;
      border: 1px solid #86efac;
    }
    @media (max-width: 600px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
      .form-group.full-width {
        grid-column: span 1;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="top-bar">
    <div class="clinic-title">
      <h1>Prem's Dental Care</h1>
      <p>Consent Form for Dental Surgery</p>
    </div>
    <div class="action-btns">
      <a href="prems-dental-care-consent-form.pdf" download="Prems-Dental-Care-Consent-Form.pdf" class="btn btn-download">
        Download Blank PDF
      </a>
    </div>
  </div>

  <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
    <div class="alert alert-success">
      Consent form saved to database, synced to Google Sheet, and emailed to premkumarnov2026@gmail.com!
    </div>
  <?php endif; ?>

  <form action="save-consent.php" method="POST" enctype="multipart/form-data">
    <div class="form-grid">
      <div class="form-group">
        <label>Date *</label>
        <input type="date" name="consent_date" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
      <div class="form-group">
        <label>Patient ID / No.</label>
        <input type="text" name="patient_id" placeholder="e.g., PDC-104">
      </div>
      <div class="form-group">
        <label>Patient Name *</label>
        <input type="text" name="patient_name" required placeholder="Enter patient name">
      </div>
      <div class="form-group">
        <label>Age (Years) *</label>
        <input type="number" name="patient_age" required min="1" max="120" placeholder="e.g., 32">
      </div>
      <div class="form-group full-width">
        <label>Doctor Name (Dr.) *</label>
        <input type="text" name="doctor_name" required placeholder="Enter doctor's name">
      </div>
      <div class="form-group">
        <label>Procedure *</label>
        <input type="text" name="dental_procedure" required placeholder="e.g., Root Canal / Extraction">
      </div>
      <div class="form-group">
        <label>Tooth / Area *</label>
        <input type="text" name="tooth_area" required placeholder="e.g., Lower Right Molar (46)">
      </div>
      <div class="form-group full-width">
        <label>Medical History, Allergies, or Current Supplements</label>
        <textarea name="medical_history" rows="3" placeholder="Write any allergies, diabetes, BP, or medicines taken (or write 'None')"></textarea>
      </div>
    </div>

    <div class="clauses-box">
      <p><strong>Explanation of Procedure & Risks:</strong> The doctor has explained to me the nature and purpose of the procedure, its expected benefits, available alternatives, and possible risks or complications such as pain, swelling, bleeding, infection, delayed healing, and potential injury to nearby teeth, gums, or nerves.</p>
      <p><strong>Anesthesia & Additional Treatment:</strong> I also give my consent for the administration of local anesthesia and for any additional or modified treatment deemed clinically necessary by the doctor during the course of the procedure.</p>
      <p><strong>Medical History Disclosure:</strong> I confirm that I have accurately informed the doctor about my complete medical history, known allergies, and all current medications or supplements I am taking.</p>

      <label class="checkbox-agree">
        <input type="checkbox" required>
        I have read and agree to the above dental surgery consent terms.
      </label>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label>Patient / Guardian Full Name *</label>
        <input type="text" name="patient_full_name" required placeholder="Full legal name">
      </div>
      <div class="form-group">
        <label>Digital Signature (Type Full Name) *</label>
        <input type="text" name="signature_text" required placeholder="Type name as digital signature">
      </div>
      <div class="form-group full-width">
        <label>Upload Signed / Scanned Consent Form (PDF, JPG, PNG - Optional)</label>
        <input type="file" name="signed_file" accept=".pdf,.jpg,.jpeg,.png">
      </div>
    </div>

    <button type="submit" class="btn btn-submit">Save & Submit Consent Form</button>
  </form>
</div>

</body>
</html>
