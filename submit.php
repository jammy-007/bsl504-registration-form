<?php
declare(strict_types=1);

// Redirect direct GET requests back to the registration form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

date_default_timezone_set('Asia/Kolkata');

/**
 * Sanitize scalar string input for safe HTML output.
 */
function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// Collect and sanitize submitted form data
$fullName    = sanitize($_POST['full_name'] ?? '');
$usn         = strtoupper(sanitize($_POST['usn'] ?? ''));
$email       = sanitize($_POST['email'] ?? '');
$phone       = sanitize($_POST['phone'] ?? '');
$dobRaw      = trim((string) ($_POST['dob'] ?? ''));
$dob         = sanitize($dobRaw);
$gender      = sanitize($_POST['gender'] ?? '');
$department  = sanitize($_POST['department'] ?? '');
$semester    = sanitize($_POST['semester'] ?? '');
$courseTrack = sanitize($_POST['course_track'] ?? '');
$address     = sanitize($_POST['address'] ?? '');
$declaration = isset($_POST['declaration']) ? 'Confirmed' : '';

$skillsRaw = $_POST['skills'] ?? [];
$skills = [];
if (is_array($skillsRaw)) {
    foreach ($skillsRaw as $skill) {
        $cleaned = sanitize((string) $skill);
        if ($cleaned !== '') {
            $skills[] = $cleaned;
        }
    }
}

// Server-side validation
$errors = [];

if ($fullName === '' || mb_strlen($fullName) < 2) {
    $errors[] = 'Full Name is required (at least 2 characters).';
}
if (!preg_match('/^[1-4][A-Z]{2}\d{2}[A-Z]{2,3}\d{3}$/', $usn)) {
    $errors[] = 'A valid USN / Student ID is required (e.g., 1BO24CS001).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid Email Address is required.';
}
if (!preg_match('/^\d{10}$/', $phone)) {
    $errors[] = 'Phone Number must be exactly 10 digits.';
}
if ($dobRaw === '' || strtotime($dobRaw) === false) {
    $errors[] = 'A valid Date of Birth is required.';
}
if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Gender selection is required.';
}
if ($department === '') {
    $errors[] = 'Department / Branch is required.';
}
if ($semester === '') {
    $errors[] = 'Semester is required.';
}
if ($courseTrack === '') {
    $errors[] = 'Course / Track Applied For is required.';
}
if (count($skills) === 0) {
    $errors[] = 'At least one Technical Skill must be selected.';
}
if ($address === '' || mb_strlen($address) < 10) {
    $errors[] = 'Residential Address is required (at least 10 characters).';
}
if ($declaration === '') {
    $errors[] = 'You must accept the declaration before submitting.';
}

// Generate Application Reference ID and formatted timestamps
$referenceId = sprintf('BRCE-2026-%04d', random_int(1000, 9999));
$submittedAt = date('d M Y, h:i A T');
$formattedDob = ($dobRaw !== '' && strtotime($dobRaw) !== false)
    ? date('d M Y', strtotime($dobRaw))
    : $dob;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo empty($errors) ? 'Registration Confirmation' : 'Submission Error'; ?> | Brindavan College of Engineering</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="brand-badge">BRCE</div>
            <div class="header-text">
                <h1>Brindavan College of Engineering</h1>
                <p>Department of Computer Science &amp; Engineering &bull; VTU Web Technology Lab (BSL504)</p>
            </div>
        </div>
    </header>

    <main class="container main-content">
        <?php if (!empty($errors)): ?>
            <section class="card error-card" aria-labelledby="error-heading">
                <div class="status-banner status-error">
                    <span class="status-icon" aria-hidden="true">!</span>
                    <div>
                        <h2 id="error-heading">Registration Submission Incomplete</h2>
                        <p>Please correct the following validation issues and submit again.</p>
                    </div>
                </div>

                <ul class="server-error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-primary">Return to Registration Form</a>
                </div>
            </section>
        <?php else: ?>
            <article class="card summary-card" aria-labelledby="confirm-heading">
                <div class="status-banner status-success">
                    <span class="status-icon" aria-hidden="true">&#10003;</span>
                    <div>
                        <h2 id="confirm-heading">Application Submitted Successfully</h2>
                        <p>Your registration has been recorded for the 2026&ndash;27 academic session.</p>
                    </div>
                </div>

                <div class="meta-strip">
                    <div class="meta-item">
                        <span class="meta-label">Application Reference ID</span>
                        <strong class="meta-value ref-code"><?php echo $referenceId; ?></strong>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Submitted On</span>
                        <strong class="meta-value"><?php echo $submittedAt; ?></strong>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Application Status</span>
                        <span class="status-pill">Confirmed</span>
                    </div>
                </div>

                <section class="summary-section">
                    <h3>Personal Information</h3>
                    <table class="details-table">
                        <tbody>
                            <tr>
                                <th>Full Name</th>
                                <td><?php echo $fullName; ?></td>
                                <th>USN / Student ID</th>
                                <td><strong><?php echo $usn; ?></strong></td>
                            </tr>
                            <tr>
                                <th>Email Address</th>
                                <td><?php echo $email; ?></td>
                                <th>Phone Number</th>
                                <td><?php echo $phone; ?></td>
                            </tr>
                            <tr>
                                <th>Date of Birth</th>
                                <td><?php echo $formattedDob; ?></td>
                                <th>Gender</th>
                                <td><?php echo $gender; ?></td>
                            </tr>
                            <tr>
                                <th>Residential Address</th>
                                <td colspan="3"><?php echo nl2br($address); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <section class="summary-section">
                    <h3>Academic &amp; Program Details</h3>
                    <table class="details-table">
                        <tbody>
                            <tr>
                                <th>Department / Branch</th>
                                <td><?php echo $department; ?></td>
                                <th>Semester</th>
                                <td><?php echo $semester; ?></td>
                            </tr>
                            <tr>
                                <th>Course / Track Applied For</th>
                                <td colspan="3"><strong><?php echo $courseTrack; ?></strong></td>
                            </tr>
                            <tr>
                                <th>Technical Skills</th>
                                <td colspan="3">
                                    <div class="tag-list">
                                        <?php foreach ($skills as $skill): ?>
                                            <span class="skill-tag"><?php echo $skill; ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Student Declaration</th>
                                <td colspan="3">Accepted &mdash; Applicant confirmed accuracy of all submitted details.</td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <div class="form-actions no-print">
                    <button type="button" class="btn btn-outline" onclick="window.print()">Print Application</button>
                    <a href="index.php" class="btn btn-primary">Submit Another Application</a>
                </div>
            </article>
        <?php endif; ?>
    </main>

    <footer class="site-footer no-print">
        <div class="container">
            <p>&copy; 2026 Brindavan College of Engineering &mdash; Dept. of CSE (VTU BSL504 Web Technology Lab)</p>
        </div>
    </footer>
</body>
</html>
