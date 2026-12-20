
<?php
require_once __DIR__.'/includes/functions.php';

$pageTitle = 'Programs | Rajeev Institute of Technology';

require __DIR__.'/includes/header.php';

$programs = [

 ['01','Computer Science & Engineering',
 'Explore software development, computing systems, algorithms and technology.',
 '⌘'],

 ['02','Information Science & Engineering',
 'Work with information systems, data, software and digital solutions.',
 '⌁'],

 ['03','Electronics & Communication Engineering',
 'Study electronic systems, communication technologies and embedded applications.',
 '◉'],

 ['04','Mechanical Engineering',
 'Understand design, manufacturing, materials and mechanical systems.',
 '⚙'],

 ['05','Civil Engineering',
 'Explore structures, construction, infrastructure and the built environment.',
 '⌂'],

 ['06','Artificial Intelligence & Machine Learning',
 'Learn about intelligent systems, data-driven methods and machine learning.',
 '✳'],

 ['07','Computer Science & Engineering (Data Science)',
 'Explore big data, data analytics, statistical methods, data visualization and intelligent decision-making.',
 '▦'],

 ['08','Electrical & Electronics Engineering',
 'Understand electrical machines, power systems, electrical circuits and renewable energy technologies.',
 'ϟ']

];

?>

<section class="page-hero">

    <span class="section-kicker">
        ACADEMIC PROGRAMS
    </span>

    <h1>
        Choose a path.<br>
        <em>Make it yours.</em>
    </h1>

    <p>
        Explore engineering disciplines and find a subject
        that matches your interests.
    </p>

</section>

<section class="section content-section">

    <div class="section-kicker">
        01 — FIND YOUR FIELD
    </div>

    <div class="program-grid">

        <?php foreach($programs as $p): ?>

        <article class="program-card">

            <div class="program-card-top">

                <span><?= e($p[0]) ?></span>

                <b><?= e($p[3]) ?></b>

            </div>

            <h3>
                <?= e($p[1]) ?>
            </h3>

            <p>
                <?= e($p[2]) ?>
            </p>

            <a href="admission.php"
               aria-label="Apply for <?= e($p[1]) ?>">

                Apply ↗

            </a>

        </article>

        <?php endforeach; ?>

    </div>

    <div class="notice">

        <b>Programme information</b>

        <p>
            Course availability, eligibility, intake, fees and
            admission routes can vary by academic year.
            Verify the latest details with the admissions office
            before applying.
        </p>

    </div>

</section>

<?php require __DIR__.'/includes/footer.php'; ?>
