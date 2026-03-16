<?php
require 'includes/db.php';

// Sync more dummy FAQs if they don't exist
$extra_faqs = [
    ["What should I do if I am confused between Science and Commerce?", "Take our career quiz! Also, analyze whether you enjoy solving mathematical and logic problems (Science) or managing accounts and reading business patterns (Commerce)."],
    ["Can a PCB student do engineering?", "No, Mathematics is generally mandatory for engineering (B.Tech). However, PCB students can go for Biotechnology or Biomedical engineering in some universities."],
    ["Is it necessary to give JEE for engineering?", "Not entirely. You can get admission into private colleges through state CETs (like MHT-CET, KCET) or the college's own entrance exam (like BITSAT, VITEEE)."],
    ["What are the highest paying jobs in Arts?", "Corporate Lawyers, senior UX/UI Designers, Civil Servants (IAS), and experienced Journalists or Psychologists earn very high packages."],
    ["Can I do MBA after B.A. or B.Sc?", "Yes! MBA is open to graduates of any stream. Many B.Tech and B.A students pursue an MBA."],
    ["Are ITI courses worth it?", "Yes, if you want immediate employment. ITI gives practical training and there is a high demand for skilled technicians in railways and manufacturing."],
    ["Which is better: CA or CS?", "CA deals mainly with auditing, tax, and accounting. CS deals with corporate laws and company management. Both are highly reputed; choose based on your interest."],
    ["Is B.Com useless nowadays?", "No degree is useless. A plain B.Com paired with skills like Tally, Excel, or pursuing professional courses like CA/CMA/MBA makes you highly employable."],
    ["Can I join the army after 10th?", "After 10th, you can join as a tradesman or General Duty soldier. To become an officer (NDA), you need to pass 12th."],
    ["What is a polytechnic diploma?", "It is a 3-year technical degree after 10th that acts as a practical alternative to 11th and 12th standard."],
    ["Can Commerce students become software developers?", "Yes, by doing courses like BCA (Bachelor of Computer Applications) or self-learning coding/bootcamps, commerce students can enter the IT sector."],
    ["Is mathematics compulsory for BBA?", "Mostly no. However, a few top universities (like NMIMS, DU) require math in 12th for BBA/BMS."],
    ["What is paramedical?", "Courses related to allied healthcare, like nursing, physiotherapy, X-ray tech, and lab tech. They are a good alternative if you don't clear NEET."],
    ["Can I go abroad for UG after 12th?", "Yes, you need to clear exams like SAT, IELTS/TOEFL, and apply to universities directly."],
    ["How much does an engineer earn initially?", "It varies wildly. A mass-recruited IT engineer starts at 3-4 LPA, while IITians/NITians or skilled developers can start at 10-20+ LPA."]
];

foreach ($extra_faqs as $fq) {
    // Basic check if question exists to avoid inserting duplicates on refresh
    $stmt = $pdo->prepare("SELECT id FROM faqs WHERE question = ?");
    $stmt->execute([$fq[0]]);
    if (!$stmt->fetch()) {
        $insert = $pdo->prepare("INSERT INTO faqs (question, answer) VALUES (?, ?)");
        $insert->execute([$fq[0], $fq[1]]);
    }
}
?>

<?php include 'includes/header.php'; ?>

<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <h2>Complete FAQs</h2>
            <p>20+ frequently asked questions about careers after 10th and 12th.</p>
        </div>

        <div class="faq-container">
            <?php
            $stmt = $pdo->query("SELECT * FROM faqs ORDER BY id ASC");
            while ($row = $stmt->fetch()) {
                echo '<div class="faq-item">';
                echo '<div class="faq-question">' . htmlspecialchars($row['question']) . ' <i class="fa-solid fa-plus"></i></div>';
                echo '<div class="faq-answer"><p>' . nl2br(htmlspecialchars($row['answer'])) . '</p></div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>