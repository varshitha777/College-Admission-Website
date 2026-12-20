<?php
require_once __DIR__.'/includes/functions.php';
if(empty($_SESSION['application'])) redirect('admission.php');
$a=$_SESSION['application'];
$pageTitle='Application Submitted | RIT';
require __DIR__.'/includes/header.php';
?>
<section class="section confirmation-wrap"><div class="success-mark">✓</div><span class="section-kicker">APPLICATION RECEIVED</span><h1>Thank you,<br><em><?= e($a['student_name']) ?>.</em></h1><p>Your admission enquiry has been recorded successfully. Keep your reference number for future communication.</p><div class="application-slip"><div><span>APPLICATION REFERENCE</span><b><?= e($a['application_id']) ?></b></div><div><span>SUBMITTED ON</span><b><?= e($a['submitted_at']) ?></b></div><div><span>PROGRAMME</span><b><?= e($a['department']) ?></b></div><div><span>EMAIL</span><b><?= e($a['email']) ?></b></div></div><a class="btn btn-dark" href="index.php">Back to home ↗</a></section>
<?php unset($_SESSION['application']); require __DIR__.'/includes/footer.php'; ?>
