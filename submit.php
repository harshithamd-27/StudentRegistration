<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Kolkata');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}
function getPostString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$fullName    = getPostString('full_name');
$email       = getPostString('email');
$phone       = getPostString('phone');
$dob         = getPostString('dob');
$gender      = getPostString('gender');
$usn         = getPostString('usn');
$program     = getPostString('program');
$department  = getPostString('department');
$semester    = getPostString('semester');
$percentage  = getPostString('percentage');
$address     = getPostString('address');
$city        = getPostString('city');
$state       = getPostString('state');
$pincode     = getPostString('pincode');
$declaration = getPostString('declaration');
$rawSkills = $_POST['skills'] ?? [];
$skills = [];
if (is_array($rawSkills)) {
    foreach ($rawSkills as $skill) {
        if (is_string($skill) && trim($skill) !== '') {
            $skills[] = trim($skill);
        }
    }
}
$errors = [];
if ($fullName === '' || strlen($fullName) < 2) {
    $errors[] = 'Full Name is required and must be at least 2 characters.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid Email Address is required.';
}
if (!preg_match('/^\d{10}$/', $phone)) {
    $errors[] = 'A valid 10-digit Mobile Number is required.';
}
$formattedDob = $dob;
$calculatedAge = null;
if ($dob === '') {
    $errors[] = 'Date of Birth is required.';
} else {
    try {
        $birthDate = new DateTimeImmutable($dob);
        $today = new DateTimeImmutable('today');
        if ($birthDate >= $today) {
            $errors[] = 'Date of Birth must be in the past.';
        } else {
            $calculatedAge = $birthDate->diff($today)->y;
            $formattedDob = $birthDate->format('d M Y');
        }
    } catch (Exception $e) {
        $errors[] = 'Invalid Date of Birth format.';
    }
}
$allowedGenders = ['Male', 'Female', 'Other'];
if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = 'Please select a valid Gender option.';
}
if ($program === '') {
    $errors[] = 'Program Applied For is required.';
}
if ($department === '') {
    $errors[] = 'Department / Branch is required.';
}
if ($semester === '') {
    $errors[] = 'Semester / Year is required.';
}
$formattedScore = $percentage;
if ($percentage === '') {
    $errors[] = 'Qualifying Score is required.';
} elseif (!preg_match('/^(\d+(?:\.\d{1,2})?)\s*(%|cgpa)?$/i', $percentage, $scoreMatch)) {
    $errors[] = 'Qualifying Score must be a valid percentage (0-100%) or CGPA (0-10 CGPA).';
} else {
    $scoreNum = (float)$scoreMatch[1];
    $scoreUnit = strtolower($scoreMatch[2] ?? '');
    if ($scoreUnit === 'cgpa') {
        if ($scoreNum < 0 || $scoreNum > 10) {
            $errors[] = 'CGPA must be between 0 and 10.';
        } else {
            $formattedScore = rtrim(rtrim(number_format($scoreNum, 2), '0'), '.') . ' CGPA';
        }
    } else {
        if ($scoreNum < 0 || $scoreNum > 100) {
            $errors[] = 'Percentage must be between 0 and 100.';
        } else {
            $formattedScore = rtrim(rtrim(number_format($scoreNum, 2), '0'), '.') . '%';
        }
    }
}
if ($address === '' || strlen($address) < 5) {
    $errors[] = 'Street Address is required (minimum 5 characters).';
}
if ($city === '') {
    $errors[] = 'City is required.';
}
if ($state === '') {
    $errors[] = 'State is required.';
}
if (!preg_match('/^\d{6}$/', $pincode)) {
    $errors[] = 'A valid 6-digit PIN / ZIP Code is required.';
}
if ($declaration !== 'Agreed') {
    $errors[] = 'You must agree to the declaration.';
}
$applicationId = 'REG-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$submittedAt = date('d M Y, h:i A T');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Application Receipt &ndash; Student Registration Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="page-wrapper">
    <header class="portal-header">
      <div class="header-badge">Academic Session 2026&ndash;27</div>
      <h1>Student Application Summary</h1>
      <p>Official confirmation record generated upon form submission.</p>
    </header>
    <main class="card">
      <?php if (!empty($errors)): ?>
        <div class="error-box">
          <h2>Submission Failed &ndash; Please Correct the Following Errors</h2>
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= escapeHtml($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="form-actions">
          <a href="index.html" class="btn btn-primary">Go Back to Form</a>
        </div>
      <?php else: ?>
        <div class="success-banner">
          <span class="success-icon" aria-hidden="true">&#10003;</span>
          <div>
            <h2>Application Submitted Successfully!</h2>
            <p>Thank you, <strong><?= escapeHtml($fullName) ?></strong>. Your registration details have been recorded and formatted below.</p>
          </div>
        </div>
        <div class="meta-strip">
          <div class="meta-item">
            Application Reference ID: <strong><?= escapeHtml($applicationId) ?></strong>
          </div>
          <div class="meta-item">
            Submitted On: <strong><?= escapeHtml($submittedAt) ?></strong>
          </div>
        </div>
        <section class="summary-section">
          <h3>1. Personal Information</h3>
          <table class="summary-table">
            <tbody>
              <tr>
                <th>Full Name</th>
                <td><?= escapeHtml($fullName) ?></td>
              </tr>
              <tr>
                <th>Email Address</th>
                <td><?= escapeHtml($email) ?></td>
              </tr>
              <tr>
                <th>Mobile Number</th>
                <td><?= escapeHtml($phone) ?></td>
              </tr>
              <tr>
                <th>Date of Birth</th>
                <td>
                  <?= escapeHtml($formattedDob) ?>
                  <?php if ($calculatedAge !== null): ?>
                    (<?= escapeHtml((string)$calculatedAge) ?> years)
                  <?php endif; ?>
                </td>
              </tr>
              <tr>
                <th>Gender</th>
                <td><?= escapeHtml($gender) ?></td>
              </tr>
            </tbody>
          </table>
        </section>
        <section class="summary-section">
          <h3>2. Academic Information</h3>
          <table class="summary-table">
            <tbody>
              <tr>
                <th>USN / Roll Number</th>
                <td><?= $usn !== '' ? escapeHtml(strtoupper($usn)) : 'Not Provided' ?></td>
              </tr>
              <tr>
                <th>Program Applied For</th>
                <td><?= escapeHtml($program) ?></td>
              </tr>
              <tr>
                <th>Department / Branch</th>
                <td><?= escapeHtml($department) ?></td>
              </tr>
              <tr>
                <th>Semester / Year</th>
                <td><?= escapeHtml($semester) ?></td>
              </tr>
              <tr>
                <th>Previous Qualifying Score</th>
                <td><?= escapeHtml($formattedScore) ?></td>
              </tr>
              <tr>
                <th>Technical Skills</th>
                <td>
                  <?php if (!empty($skills)): ?>
                    <div class="skill-tags">
                      <?php foreach ($skills as $skill): ?>
                        <span class="skill-tag"><?= escapeHtml($skill) ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php else: ?>
                    None Selected
                  <?php endif; ?>
                </td>
              </tr>
            </tbody>
          </table>
        </section>
        <section class="summary-section">
          <h3>3. Residential Address</h3>
          <table class="summary-table">
            <tbody>
              <tr>
                <th>Street Address</th>
                <td><?= nl2br(escapeHtml($address)) ?></td>
              </tr>
              <tr>
                <th>City</th>
                <td><?= escapeHtml($city) ?></td>
              </tr>
              <tr>
                <th>State</th>
                <td><?= escapeHtml($state) ?></td>
              </tr>
              <tr>
                <th>PIN / ZIP Code</th>
                <td><?= escapeHtml($pincode) ?></td>
              </tr>
              <tr>
                <th>Declaration</th>
                <td>Confirmed &amp; Agreed</td>
              </tr>
            </tbody>
          </table>
        </section>
        <div class="form-actions no-print">
          <a href="index.html" class="btn btn-secondary">Submit Another Application</a>
          <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
        </div>
      <?php endif; ?>
    </main>

    <footer class="portal-footer">
      <p>Student Registration Portal &bull; Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP</p>
    </footer>
  </div>
</body>
</html>
