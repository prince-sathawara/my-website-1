<?php
require 'includes/db.php';

$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $class = trim($_POST['class']);
    $field = trim($_POST['field']);

    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || empty($class)) {
        $msg = "Please fill all required fields.";
        $msgType = "danger";
    } else {
        try {
            // Prepared statement
            $stmt = $pdo->prepare("INSERT INTO students (name, email, phone, current_class, interested_field) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $class, $field]);
            $msg = "Registration successful! We will guide you on your career shortly.";
            $msgType = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $msg = "Email already registered.";
            } else {
                $msg = "Database error: " . $e->getMessage();
            }
            $msgType = "danger";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Course Registration</h2>
            <p>Enroll in our professional courses to kickstart your career immediately.</p>
        </div>

        <div class="form-container">
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msgType; ?>">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" required placeholder="john@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number *</label>
                    <input type="text" name="phone" class="form-control" required placeholder="+91 9876543210">
                </div>
                <div class="form-group">
                    <label class="form-label">Current Class *</label>
                    <select name="class" class="form-control" required>
                        <option value="">Select Class</option>
                        <option value="10th">10th Standard</option>
                        <option value="11th">11th Standard</option>
                        <option value="12th">12th Standard</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Select Course *</label>
                    <select name="field" class="form-control" required>
                        <option value="">Choose Course</option>
                        <?php
                        $course_id = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
                        $c_stmt = $pdo->query("SELECT id, title, fee FROM courses_list ORDER BY title ASC");
                        while ($c = $c_stmt->fetch()):
                            $sel = ($course_id === $c['id']) ? 'selected' : '';
                            ?>
                            <option value="<?php echo htmlspecialchars($c['title'] . ' (' . $c['fee'] . ')'); ?>" <?php echo $sel; ?>>
                                <?php echo htmlspecialchars($c['title']); ?> (<?php echo htmlspecialchars($c['fee']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Register Now</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>