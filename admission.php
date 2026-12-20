
<?php

require_once __DIR__ . '/includes/functions.php';

$errors = [];

$fields = [
    'student_name',
    'dob',
    'gender',
    'email',
    'phone',
    'parent_name',
    'parent_phone',
    'qualification',
    'board',
    'passing_year',
    'percentage',
    'department',
    'admission_type',
    'address'
];

$old = array_fill_keys($fields, '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($fields as $f) {
        $old[$f] = trim((string)($_POST[$f] ?? ''));
    }

    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Refresh the page and submit again.';
    }

    if (!preg_match("/^[\p{L} .'-]{2,70}$/u", $old['student_name'])) {
        $errors[] = 'Enter a valid student name.';
    }

    if ($old['dob'] === '' || strtotime($old['dob']) === false) {
        $errors[] = 'Enter a valid date of birth.';
    }

    if (!in_array($old['gender'], ['Female', 'Male', 'Other', 'Prefer not to say'], true)) {
        $errors[] = 'Select gender.';
    }

    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (!preg_match('/^[6-9][0-9]{9}$/', $old['phone'])) {
        $errors[] = 'Enter a valid 10-digit student mobile number.';
    }

    if (!preg_match("/^[\p{L} .'-]{2,70}$/u", $old['parent_name'])) {
        $errors[] = 'Enter a valid parent/guardian name.';
    }

    if (!preg_match('/^[6-9][0-9]{9}$/', $old['parent_phone'])) {
        $errors[] = 'Enter a valid parent/guardian mobile number.';
    }

    if (!in_array($old['qualification'], ['PUC / 12th', 'Diploma', 'Other'], true)) {
        $errors[] = 'Select your qualifying examination.';
    }

    if ($old['board'] === '') {
        $errors[] = 'Enter your board or institution.';
    }

    if (!preg_match('/^(19|20)[0-9]{2}$/', $old['passing_year'])) {
        $errors[] = 'Enter a valid passing year.';
    }

    if (
        !is_numeric($old['percentage']) ||
        $old['percentage'] < 0 ||
        $old['percentage'] > 100
    ) {
        $errors[] = 'Enter marks/percentage between 0 and 100.';
    }

    if (!in_array($old['department'], departments(), true)) {
        $errors[] = 'Select a valid programme.';
    }

    if (!in_array($old['admission_type'], ['CET', 'COMEDK', 'Management', 'Diploma lateral entry', 'Other'], true)) {
        $errors[] = 'Select admission category.';
    }

    if (strlen($old['address']) < 10 || strlen($old['address']) > 500) {
        $errors[] = 'Address must be between 10 and 500 characters.';
    }

    if (!$errors) {

        $record = [
            'application_id' => 'RIT' . date('ymd') . strtoupper(bin2hex(random_bytes(3))),
            'submitted_at' => date('d M Y, h:i A')
        ] + $old;

        $dir = __DIR__ . '/data';

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $dir . '/applications.csv';

        $new = !file_exists($path) || filesize($path) === 0;

        $fp = fopen($path, 'a');

        if ($fp) {

            if (flock($fp, LOCK_EX)) {

                if ($new) {
                    fputcsv($fp, array_keys($record));
                }

                fputcsv($fp, array_values($record));

                fflush($fp);

                flock($fp, LOCK_UN);

                fclose($fp);

                $_SESSION['application'] = $record;

                redirect('confirmation.php');

            } else {

                fclose($fp);
                $errors[] = 'Unable to lock the application file. Please try again.';
            }

        } else {

            $errors[] = 'Unable to save the application. Check folder permissions.';
        }
    }
}

$pageTitle = 'Admission Portal | Rajeev Institute of Technology';

require __DIR__ . '/includes/header.php';

?>

<section class="page-hero compact">

    <span class="section-kicker">
        ONLINE ADMISSION PORTAL · 2026–27
    </span>

    <h1>
        Your next chapter<br>
        <em>starts here.</em>
    </h1>

    <p>
        Complete the application form carefully.
        Fields marked * are required.
    </p>

</section>

<section class="section form-section">

    <div class="form-intro">

        <span class="section-kicker">
            APPLICATION FORM
        </span>

        <h2>
            Student<br>
            <em>details.</em>
        </h2>

        <p>
            Submit your information for an admission enquiry.
            Submission does not guarantee admission or confirm seat allotment.
        </p>

        <div class="form-aside-note">
            RAJEEV INSTITUTE OF TECHNOLOGY<br>
            HASSAN · KARNATAKA
        </div>

    </div>

    <div class="form-panel">

        <?php if ($errors): ?>

            <div class="error-box">

                <b>Please review:</b>

                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>

            </div>

        <?php endif; ?>

        <form id="admissionForm" method="post" action="admission.php" novalidate>

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <h3 class="form-subtitle">
                01 / Personal information
            </h3>

            <div class="form-grid">

                <label class="field full">
                    <span>Student full name *</span>

                    <input
                        name="student_name"
                        id="student_name"
                        value="<?= e($old['student_name']) ?>"
                        maxlength="70"
                        required
                        placeholder="As per your marks card"
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Date of birth *</span>

                    <input
                        type="date"
                        name="dob"
                        value="<?= e($old['dob']) ?>"
                        required
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Gender *</span>

                    <select name="gender" required>
                        <option value="">Select</option>

                        <?php foreach (['Female', 'Male', 'Other', 'Prefer not to say'] as $v): ?>
                            <option value="<?= e($v) ?>" <?= $old['gender'] === $v ? 'selected' : '' ?>>
                                <?= e($v) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Email address *</span>

                    <input
                        type="email"
                        name="email"
                        value="<?= e($old['email']) ?>"
                        required
                        placeholder="you@example.com"
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Student mobile number *</span>

                    <input
                        type="tel"
                        name="phone"
                        value="<?= e($old['phone']) ?>"
                        maxlength="10"
                        inputmode="numeric"
                        required
                        placeholder="10-digit number"
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Parent / guardian name *</span>

                    <input
                        name="parent_name"
                        value="<?= e($old['parent_name']) ?>"
                        required
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Parent / guardian mobile *</span>

                    <input
                        type="tel"
                        name="parent_phone"
                        value="<?= e($old['parent_phone']) ?>"
                        maxlength="10"
                        inputmode="numeric"
                        required
                    >

                    <small class="field-error"></small>
                </label>

            </div>

            <h3 class="form-subtitle">
                02 / Academic information
            </h3>

            <div class="form-grid">

                <label class="field">
                    <span>Qualifying examination *</span>

                    <select name="qualification" required>
                        <option value="">Select</option>

                        <?php foreach (['PUC / 12th', 'Diploma', 'Other'] as $v): ?>
                            <option value="<?= e($v) ?>" <?= $old['qualification'] === $v ? 'selected' : '' ?>>
                                <?= e($v) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Board / institution *</span>

                    <input
                        name="board"
                        value="<?= e($old['board']) ?>"
                        required
                        placeholder="Board or college name"
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Year of passing *</span>

                    <input
                        type="number"
                        name="passing_year"
                        min="1990"
                        max="<?= date('Y') ?>"
                        value="<?= e($old['passing_year']) ?>"
                        required
                        placeholder="2026"
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field">
                    <span>Percentage / marks *</span>

                    <input
                        type="number"
                        name="percentage"
                        min="0"
                        max="100"
                        step="0.01"
                        value="<?= e($old['percentage']) ?>"
                        required
                        placeholder="e.g. 85.5"
                    >

                    <small class="field-error"></small>
                </label>

                <label class="field full">
                    <span>Preferred programme *</span>

                    <select name="department" required>
                        <option value="">Choose a programme</option>

                        <?php foreach (departments() as $d): ?>
                            <option
                                value="<?= e($d) ?>"
                                <?= $old['department'] === $d ? 'selected' : '' ?>
                            >
                                <?= e($d) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <small class="field-error"></small>
                </label>

                <label class="field full">
                    <span>Admission category *</span>

                    <select name="admission_type" required>
                        <option value="">Select category</option>

                        <?php foreach (['CET', 'COMEDK', 'Management', 'Diploma lateral entry', 'Other'] as $v): ?>
                            <option value="<?= e($v) ?>" <?= $old['admission_type'] === $v ? 'selected' : '' ?>>
                                <?= e($v) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <small class="field-error"></small>
                </label>

                <label class="field full">
                    <span>Full postal address *</span>

                    <textarea
                        name="address"
                        rows="4"
                        maxlength="500"
                        required
                        placeholder="House / street, town, district, state and PIN code"
                    ><?= e($old['address']) ?></textarea>

                    <small class="field-error"></small>
                </label>

            </div>

            <label class="consent">

                <input
                    type="checkbox"
                    id="consent"
                    required
                >

                <span>
                    I confirm that the information provided is accurate
                    and may be used by the college for admission enquiry follow-up.
                </span>

            </label>

            <button class="btn btn-dark submit-btn" type="submit">
                Submit application ↗
            </button>

            <p class="privacy-note">
                Your application is stored in the website's local CSV file.
                Protect the data folder and use HTTPS before publishing this project online.
            </p>

        </form>

    </div>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
