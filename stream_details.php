<?php
$stream_id = isset($_GET['id']) ? $_GET['id'] : 'science';

$streams_data = [
    'science' => [
        'title' => 'Science Stream',
        'overview' => 'The Science stream is generally divided into two main branches: Non-Medical (PCM - Physics, Chemistry, Math) and Medical (PCB - Physics, Chemistry, Biology). It involves the systematic study of naturally occurring phenomena through observation and experimentation.',
        'eligibility' => 'Completion of 10th standard with a minimum percentage (usually 50-60%) in science and math.',
        'subjects' => ['Physics', 'Chemistry', 'Mathematics', 'Biology', 'Computer Science', 'English'],
        'careers' => ['Software Engineer', 'Doctor (MBBS)', 'Mechanical Engineer', 'Architect', 'Data Scientist', 'Commercial Pilot', 'Pharmacist'],
        'salary' => '₹4,000,000 - ₹15,000,000+ per annum (depending on specialization and college)',
        'scope' => 'High scope locally and internationally. Rapid growth in AI, Biotechnology, and IT fields.',
        'colleges' => ['IITs (Indian Institutes of Technology)', 'AIIMS (All India Institutes of Medical Sciences)', 'NITs (National Institutes of Technology)', 'BITS Pilani']
    ],
    'commerce' => [
        'title' => 'Commerce Stream',
        'overview' => 'Commerce is the study of trade and business activities such as the exchange of goods and services from producer to final consumer. It includes finance, accounting, economics, and business management.',
        'eligibility' => 'Completion of 10th standard. Mathematics is optional but recommended for certain courses.',
        'subjects' => ['Accountancy', 'Business Studies', 'Economics', 'Mathematics', 'Informatics Practices', 'English'],
        'careers' => ['Chartered Accountant (CA)', 'Company Secretary (CS)', 'Investment Banker', 'Financial Analyst', 'Marketing Manager', 'HR Manager'],
        'salary' => '₹3,000,000 - ₹12,000,000+ per annum',
        'scope' => 'Evergreen field as every company requires accountants and managers. High growth in FinTech.',
        'colleges' => ['SRCC Delhi', 'St. Xavier\'s College Mumbai', 'Lady Shri Ram College Delhi', 'Christ University Bangalore']
    ],
    'arts' => [
        'title' => 'Arts & Humanities',
        'overview' => 'Arts is the study of human condition and society. It encompasses literature, history, political science, sociology, psychology, and fine arts.',
        'eligibility' => 'Completion of 10th standard.',
        'subjects' => ['History', 'Political Science', 'Geography', 'Sociology', 'Psychology', 'Literature/Languages'],
        'careers' => ['Lawyer', 'Civil Servant (IAS/IPS)', 'Journalist', 'Graphic Designer', 'Psychologist', 'Content Writer', 'Teacher'],
        'salary' => '₹2,500,000 - ₹10,000,000+ per annum (highly variable based on field)',
        'scope' => 'Wide variety of career choices. Increasing demand for UI/UX designers, cognitive psychologists, and digital journalists.',
        'colleges' => ['St. Stephen\'s College Delhi', 'Hindu College', 'Loyola College Chennai', ' Presidency College Chennai']
    ],
    'diploma' => [
        'title' => 'Polytechnic Diploma',
        'overview' => 'Diploma courses offer technical and practical knowledge without going deeply into the theoretical part. These are usually 3-year courses after 10th.',
        'eligibility' => 'Completion of 10th standard with math and science.',
        'subjects' => ['Applied Physics', 'Applied Math', 'Engineering Drawing', 'Core Engineering Subjects'],
        'careers' => ['Junior Engineer', 'Lab Assistant', 'Technical Support', 'Foreman'],
        'salary' => '₹1,500,000 - ₹4,000,000+ per annum (starting)',
        'scope' => 'Direct entry to 2nd year B.Tech. High demand in manufacturing and construction industries.',
        'colleges' => ['Government Polytechnic Institutes', 'VJTI Mumbai', 'Jamia Millia Islamia']
    ],
    'iti' => [
        'title' => 'ITI (Industrial Training Institute)',
        'overview' => 'ITI courses are designed to provide vocational training to Indian students. They focus on providing skills required to work in various industries.',
        'eligibility' => 'Completion of 8th, 10th, or 12th standard (depends on the trade).',
        'subjects' => ['Trade Theory', 'Trade Practical', 'Engineering Drawing', 'Workshop Calculation'],
        'careers' => ['Electrician', 'Fitter', 'Welder', 'Mechanic', 'Plumber', 'Draftsman'],
        'salary' => '₹1,000,000 - ₹3,000,000+ per annum',
        'scope' => 'Immediate employment opportunities in factories, railways, and self-employment.',
        'colleges' => ['Government ITIs across all districts', 'Private ITIs']
    ],
    'professional' => [
        'title' => 'Professional/Short-Term Courses',
        'overview' => 'These courses are skill-oriented and designed to make a student job-ready in a short span, often varying from 3 to 12 months.',
        'eligibility' => 'Varies. Usually 10th or 12th pass.',
        'subjects' => ['Skill specific (e.g., SEO, HTML/CSS, Tally, Video Editing)'],
        'careers' => ['Digital Marketer', 'Web Developer', 'Animator', 'Fitness Trainer', 'Event Manager'],
        'salary' => '₹2,000,000 - ₹8,000,000+ per annum',
        'scope' => 'Very high in the gig economy. Mostly relevant for freelancers and modern startups.',
        'colleges' => ['Online Platforms (Udemy, Coursera)', 'Private Training Bootcamps', 'NIIT']
    ]
];

$data = isset($streams_data[$stream_id]) ? $streams_data[$stream_id] : $streams_data['science'];

require_once 'includes/db.php';
$c_stmt = $pdo->prepare("SELECT career_name FROM careers WHERE LOWER(stream) = ?");
$c_stmt->execute([strtolower($stream_id)]);
$dynamic_careers = $c_stmt->fetchAll(PDO::FETCH_COLUMN);

if (!empty($dynamic_careers)) {
    $data['careers'] = array_merge($data['careers'], $dynamic_careers);
}

include 'includes/header.php';
?>

<section class="section section-bg">
    <div class="container">
        <div class="section-header"
            style="text-align: left; border-bottom: 2px solid var(--primary-purple); padding-bottom: 20px;">
            <h1 style="color: var(--primary-blue); font-size: 2.5rem; margin-bottom: 10px;">
                <?php echo htmlspecialchars($data['title']); ?></h1>
            <p style="font-size: 1.1rem;">Detailed overview, eligibility, and career paths.</p>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 40px; margin-top: 40px;">

            <div style="flex: 2; min-width: 300px;">
                <h3 style="color: var(--primary-purple);">Overview</h3>
                <p><?php echo htmlspecialchars($data['overview']); ?></p>

                <h3 style="color: var(--primary-purple); margin-top: 30px;">Eligibility Criteria</h3>
                <p><?php echo htmlspecialchars($data['eligibility']); ?></p>

                <h3 style="color: var(--primary-purple); margin-top: 30px;">Core Subjects</h3>
                <ul style="list-style: square; padding-left: 20px; line-height: 1.8;">
                    <?php foreach ($data['subjects'] as $sub): ?>
                        <li><?php echo htmlspecialchars($sub); ?></li>
                    <?php endforeach; ?>
                </ul>

                <h3 style="color: var(--primary-purple); margin-top: 30px;">Future Scope & Demand</h3>
                <p><?php echo htmlspecialchars($data['scope']); ?></p>
            </div>

            <div
                style="flex: 1; min-width: 250px; background: var(--white); padding: 30px; border-radius: 12px; box-shadow: var(--shadow); height: fit-content;">

                <h4 style="border-bottom: 1px solid #E5E7EB; padding-bottom: 10px; margin-bottom: 15px;">Key Career
                    Options</h4>
                <ul style="list-style: none; padding: 0; line-height: 2;">
                    <?php foreach ($data['careers'] as $car): ?>
                        <li><i class="fa-solid fa-check text-success" style="color: #10B981; margin-right: 10px;"></i>
                            <?php echo htmlspecialchars($car); ?></li>
                    <?php endforeach; ?>
                </ul>

                <h4
                    style="border-bottom: 1px solid #E5E7EB; padding-bottom: 10px; margin-bottom: 15px; margin-top: 30px;">
                    Expected Salary Range</h4>
                <p style="font-weight: 600; color: var(--primary-blue);"><i class="fa-solid fa-indian-rupee-sign"></i>
                    <?php echo htmlspecialchars($data['salary']); ?></p>

                <h4
                    style="border-bottom: 1px solid #E5E7EB; padding-bottom: 10px; margin-bottom: 15px; margin-top: 30px;">
                    Top Colleges/Institutions</h4>
                <ul style="list-style: circle; padding-left: 20px; font-size: 0.95rem;">
                    <?php foreach ($data['colleges'] as $col): ?>
                        <li><?php echo htmlspecialchars($col); ?></li>
                    <?php endforeach; ?>
                </ul>

                <div style="margin-top: 30px; text-align: center;">
                    <a href="register.php" class="btn btn-primary" style="width: 100%;">Get Guidance</a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>