<?php
require 'includes/db.php';
include 'includes/header.php';

// Fetch all courses
$stmt = $pdo->query("SELECT * FROM courses_list ORDER BY created_at DESC");
$courses = $stmt->fetchAll();

// Group by category
$grouped_courses = [];
foreach ($courses as $c) {
    $cat = $c['category'];
    if (!isset($grouped_courses[$cat])) {
        $grouped_courses[$cat] = [];
    }
    $grouped_courses[$cat][] = $c;
}

// Define desired category order so 10th is first
$category_order = [
    'After 10th' => 1,
    'After 11th' => 2,
    'After 12th' => 3,
    'Diploma' => 4,
    'ITI/Vocational' => 5,
    'Professional' => 6
];

// Sort grouped_courses based on predefined order
uksort($grouped_courses, function ($a, $b) use ($category_order) {
    $order_a = isset($category_order[$a]) ? $category_order[$a] : 99;
    $order_b = isset($category_order[$b]) ? $category_order[$b] : 99;
    return $order_a - $order_b;
});
?>

<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <h2>Explore Our Courses</h2>
            <p>We provide comprehensive educational programs starting right from 10th grade till Professional
                certifications.</p>
        </div>

        <?php if (empty($grouped_courses)): ?>
            <div style="text-align:center; padding: 40px;">
                <p>No courses available right now. Please check back later.</p>
            </div>
        <?php else: ?>

            <div class="course-tabs"
                style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-bottom: 40px;">
                <button class="btn btn-primary tab-btn active" data-target="all"
                    style="border-radius: 30px; padding: 10px 25px;">All Courses</button>
                <?php foreach (array_keys($grouped_courses) as $cat): ?>
                    <button class="btn btn-outline tab-btn" data-target="<?php echo md5($cat); ?>"
                        style="border-radius: 30px; padding: 10px 25px;"><?php echo htmlspecialchars($cat); ?></button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($grouped_courses as $category => $category_courses): ?>
                <div class="course-category-section" id="cat-<?php echo md5($category); ?>" style="margin-bottom: 60px;">
                    <h3
                        style="color: var(--primary-purple); border-bottom: 2px solid var(--primary-purple); display: inline-block; margin-bottom: 20px; padding-bottom: 5px;">
                        <i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($category); ?> Courses
                    </h3>

                    <div class="cards-grid">
                        <?php foreach ($category_courses as $course): ?>
                            <div class="card">
                                <div class="card-icon"><i class="fa-solid <?php echo htmlspecialchars($course['icon']); ?>"></i>
                                </div>
                                <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                                <p><?php echo htmlspecialchars($course['description']); ?></p>

                                <div style="font-size:1.8rem; color:var(--primary-blue); font-weight:bold; margin:15px 0;">
                                    <?php echo htmlspecialchars($course['fee']); ?>
                                </div>

                                <ul style="text-align: left; margin-bottom: 20px; font-size: 0.95rem; line-height: 1.8;">
                                    <li><i class="fa-solid fa-clock " style="color: var(--primary-blue); margin-right: 5px;"></i>
                                        Duration: <?php echo htmlspecialchars($course['duration']); ?></li>
                                    <?php
                                    $benefits = explode('|', $course['benefits']);
                                    foreach ($benefits as $ben):
                                        if (trim($ben)):
                                            ?>
                                            <li><i class="fa-solid fa-check text-success" style="color: #10B981; margin-right: 5px;"></i>
                                                <?php echo htmlspecialchars(trim($ben)); ?></li>
                                                                <?php
                                        endif;
                                    endforeach;
                                    ?>
                                </ul>

                                <a href="register.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary"
                                    style="width: 100%;">Enroll Now</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </div>
</section>

<script>
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            // Remove active primary style from all
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-outline');
            });

            // Add active primary style to clicked button
            this.classList.remove('btn-outline');
            this.classList.add('btn-primary', 'active');

            // Show/Hide specific sections
            const target = this.getAttribute('data-target');
            document.querySelectorAll('.course-category-section').forEach(sec => {
                if (target === 'all' || sec.id === 'cat-' + target) {
                    sec.style.display = 'block';
                } else {
                    sec.style.display = 'none';
                }
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>