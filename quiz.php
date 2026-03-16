<?php include 'includes/header.php'; ?>
<?php
$quizAllowed = isset($_SESSION['quiz_unlocked']) && $_SESSION['quiz_unlocked'] === true;

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unlock_quiz'])) {
    require_once 'includes/db.php';
    $name = trim($_POST['q_name']);
    $email = trim($_POST['q_email']);
    $phone = trim($_POST['q_phone']);
    $inquiry_for = "Career Quiz Unlock";

    if (!empty($name) && !empty($email) && !empty($phone)) {
        $stmt = $pdo->prepare("INSERT INTO inquiries (name, email, phone, inquiry_for, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $inquiry_for, "User requested to unlock career quiz."]);
        $_SESSION['quiz_unlocked'] = true;
        $_SESSION['quiz_user_name'] = $name;
        $_SESSION['quiz_user_email'] = $email;
        $_SESSION['quiz_user_phone'] = $phone;
        $quizAllowed = true;
    } else {
        $msg = "Please fill all required details to proceed.";
    }
}

// Fetch Quiz Questions
$quizQuestionsData = [];
if ($quizAllowed) {
    require_once 'includes/db.php';
    $stmt = $pdo->query("SELECT * FROM quiz_questions");
    while ($row = $stmt->fetch()) {
        $quizQuestionsData[] = [
            'q' => $row['question'],
            'opts' => [
                ['text' => $row['opt_science'], 'stream' => 'science'],
                ['text' => $row['opt_commerce'], 'stream' => 'commerce'],
                ['text' => $row['opt_arts'], 'stream' => 'arts'],
                ['text' => $row['opt_diploma'], 'stream' => 'diploma']
            ]
        ];
    }
}
?>

<section class="section" style="padding-top: 40px;">
    <div class="container">
        <div class="section-header">
            <h2>Career Assessment Quiz</h2>
            <p>Find out which stream fits your personality, interests, and skills.</p>
        </div>

        <?php if (!$quizAllowed): ?>
            <div class="form-container" style="text-align: left;">
                <h3 style="margin-bottom: 20px; color: var(--primary-blue); text-align: center;">Unlock Free Career Quiz
                </h3>
                <p style="text-align: center; margin-bottom: 20px;">Please provide your basic details to unlock the career
                    assessment quiz.</p>
                <?php if ($msg)
                    echo "<div class='alert alert-danger'>$msg</div>"; ?>
                <form method="POST" action="">
                    <input type="hidden" name="unlock_quiz" value="1">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="q_name" class="form-control" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="q_email" class="form-control" required placeholder="john@example.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number *</label>
                        <input type="text" name="q_phone" class="form-control" required placeholder="+91 9876543210">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Unlock & Start Quiz Now</button>
                </form>
            </div>
        <?php else: ?>

            <div class="quiz-container" id="quizContainer">
                <div class="quiz-header">
                    <h3 id="questionCounter">Question 1 of 15</h3>
                    <div class="progress-bar">
                        <div class="progress" id="progressBar"></div>
                    </div>
                </div>

                <form id="quizForm">
                    <div id="questionsArea">
                        <!-- Questions will be injected via JS -->
                    </div>

                    <div class="quiz-footer">
                        <button type="button" id="prevBtn" class="btn btn-outline" style="display: none;">Previous</button>
                        <button type="button" id="nextBtn" class="btn btn-primary">Next</button>
                        <button type="button" id="submitBtn" class="btn btn-primary" style="display: none;">Submit
                            Quiz</button>
                    </div>
                </form>
            </div>

            <div class="result-container" id="resultContainer">
                <h2>Your Result</h2>
                <p>Based on your answers, your highly recommended stream is:</p>
                <div class="recommended-stream" id="resultText">Science</div>
                <p id="resultDesc">You show a strong aptitude for logic, technology, and problem solving.</p>

                <div style="margin-top: 30px; display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
                    <a href="stream_details.php" id="exploreBtn" class="btn btn-primary">Explore This Stream</a>
                    <a href="courses.php" id="exploreCoursesBtn" class="btn btn-primary"
                        style="background: var(--primary-purple); border-color: var(--primary-purple);">Explore Courses For
                        This Field</a>
                    <button onclick="location.reload()" class="btn btn-outline">Retake Quiz</button>
                </div>
            </div>
        </div>

    <?php endif; ?>
    </div>
</section>

<script>
    const quizQuestions = <?php echo json_encode($quizQuestionsData); ?>;

    let currentQ = 0;
    const scores = { science: 0, commerce: 0, arts: 0, diploma: 0 };
    const qArea = document.getElementById('questionsArea');

    function renderQuestions() {
        qArea.innerHTML = '';
        quizQuestions.forEach((qObj, index) => {
            const div = document.createElement('div');
            div.className = `question-block ${index === 0 ? 'active' : ''}`;
            div.id = `q_${index}`;

            let html = `<h4>${index + 1}. ${qObj.q}</h4><div class="options-grid">`;
            qObj.opts.forEach((opt, oIndex) => {
                html += `
                <label class="option-label">
                    <input type="radio" name="q${index}" value="${opt.stream}" required>
                    <span>${opt.text}</span>
                </label>
            `;
            });
            html += `</div>`;
            div.innerHTML = html;
            qArea.appendChild(div);
        });
    }

    function updateUI() {
        document.querySelectorAll('.question-block').forEach((el, i) => {
            el.classList.toggle('active', i === currentQ);
        });

        document.getElementById('questionCounter').innerText = `Question ${currentQ + 1} of ${quizQuestions.length}`;
        document.getElementById('progressBar').style.width = `${((currentQ) / quizQuestions.length) * 100}%`;

        document.getElementById('prevBtn').style.display = currentQ > 0 ? 'block' : 'none';

        if (currentQ === quizQuestions.length - 1) {
            document.getElementById('nextBtn').style.display = 'none';
            document.getElementById('submitBtn').style.display = 'block';
        } else {
            document.getElementById('nextBtn').style.display = 'block';
            document.getElementById('submitBtn').style.display = 'none';
        }
    }

    document.getElementById('nextBtn').addEventListener('click', () => {
        const selected = document.querySelector(`input[name="q${currentQ}"]:checked`);
        if (!selected) {
            alert("Please select an option to continue.");
            return;
        }
        currentQ++;
        updateUI();
    });

    document.getElementById('prevBtn').addEventListener('click', () => {
        currentQ--;
        updateUI();
    });

    document.getElementById('submitBtn').addEventListener('click', () => {
        const selected = document.querySelector(`input[name="q${currentQ}"]:checked`);
        if (!selected) {
            alert("Please select an option to submit.");
            return;
        }

        document.getElementById('progressBar').style.width = '100%';
        calculateResult();
    });

    function calculateResult() {
        // Reset scores
        scores.science = 0; scores.commerce = 0; scores.arts = 0; scores.diploma = 0;

        for (let i = 0; i < quizQuestions.length; i++) {
            const sel = document.querySelector(`input[name="q${i}"]:checked`);
            if (sel) scores[sel.value]++;
        }

        let highest = 'science';
        let maxScore = scores.science;

        if (scores.commerce > maxScore) { maxScore = scores.commerce; highest = 'commerce'; }
        if (scores.arts > maxScore) { maxScore = scores.arts; highest = 'arts'; }
        if (scores.diploma > maxScore) { maxScore = scores.diploma; highest = 'diploma'; }

        document.getElementById('quizContainer').style.display = 'none';
        document.getElementById('resultContainer').style.display = 'block';

        const descriptions = {
            science: "You show a strong aptitude for logic, technology, and problem solving. Fields like Engineering, Medicine, and IT would suit you best.",
            commerce: "You have a knack for numbers, organization, and business logic. Management, CA, CS, and business studies are your pathways.",
            arts: "You have a creative and expressive mind with an interest in human society. Media, Law, Design, and Civil services are ideal options.",
            diploma: "You prefer a hands-on approach and practical learning. A Polytechnic diploma or specialized vocational course is perfect for early career placement."
        };

        const names = { science: 'Science', commerce: 'Commerce', arts: 'Arts / Humanities', diploma: 'Diploma / Vocational' };

        document.getElementById('resultText').innerText = names[highest];
        document.getElementById('resultDesc').innerText = descriptions[highest];
        document.getElementById('exploreBtn').href = `stream_details.php?id=${highest}`;

        // Save result via AJAX
        fetch('save_quiz.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'recommended_stream=' + encodeURIComponent(names[highest])
        }).then(res => res.text()).then(data => console.log(data));
    }

    renderQuestions();
</script>

<?php include 'includes/footer.php'; ?>