<?php
require_once __DIR__.'/includes/functions.php';
$pageTitle='Facilities | Rajeev Institute of Technology';
require __DIR__.'/includes/header.php';
$items=[
 ['▤','Library','Learning resources, reference materials and a quiet environment for academic study.'],
 ['⌘','Computer laboratories','Computer-based practical learning and opportunities to build technical skills.'],
 ['⚙','Engineering laboratories','Hands-on learning that supports department-level practical activities.'],
 ['♧','Sports and activities','Opportunities to develop fitness, teamwork and participation beyond the classroom.'],
 ['◎','Training and placement','Career guidance, employability preparation and professional development.'],
 ['✳','Innovation and projects','A space for student projects, technical events and creative problem-solving.'],
 ['⌂','Campus support','Student-focused services and shared spaces that support campus life.'],
 ['▥','Seminar and learning spaces','Spaces for presentations, workshops, discussions and knowledge sharing.']
];
?>
<section class="page-hero"><span class="section-kicker">CAMPUS EXPERIENCE</span><h1>Space to learn.<br><em>Room to grow.</em></h1><p>Explore facilities and learning opportunities that can support your academic journey.</p></section>
<section class="section content-section"><div class="section-heading"><div><span class="section-kicker">01 — CAMPUS FACILITIES</span><h2>Make every day<br><em>count.</em></h2></div><p>Facility availability, timings and access rules may change. Contact the college for the latest information.</p></div>
<div class="facility-grid"><?php foreach($items as $i=>$item): ?><article class="facility-card"><div class="facility-icon"><?= e($item[0]) ?></div><span class="card-number"><?= sprintf('%02d',$i+1) ?></span><h3><?= e($item[1]) ?></h3><p><?= e($item[2]) ?></p></article><?php endforeach; ?></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
