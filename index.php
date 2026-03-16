<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content">
        <h1>Confused After 10th or 12th? <span>Get Career Guidance Now</span></h1>
        <p>Discover your true potential. Take our scientifically designed career quiz, explore different streams, and
            find the perfect path for a successful future.</p>
        <div class="hero-buttons">
            <a href="streams.php#after10th" class="btn btn-primary">After 10th</a>
            <a href="streams.php#after12th" class="btn btn-outline">After 12th</a>
            <a href="quiz.php" class="btn btn-primary"><i class="fa-solid fa-brain"></i> Career Quiz</a>
        </div>
    </div>
</section>

<!-- Career Streams Overview -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Explore Career Streams</h2>
            <p>Dive deep into different educational paths and find what suits you best.</p>
        </div>
        <div class="cards-grid">
            <a href="stream_details.php?id=science" class="card">
                <div class="card-icon"><i class="fa-solid fa-flask"></i></div>
                <h3>Science</h3>
                <p>Engineering, Medical, IT, Architecture and more.</p>
            </a>
            <a href="stream_details.php?id=commerce" class="card">
                <div class="card-icon"><i class="fa-solid fa-chart-line"></i></div>
                <h3>Commerce</h3>
                <p>CA, CS, Business Management, Finance and Accounting.</p>
            </a>
            <a href="stream_details.php?id=arts" class="card">
                <div class="card-icon"><i class="fa-solid fa-palette"></i></div>
                <h3>Arts / Humanities</h3>
                <p>Law, Design, Journalism, Psychology, Civil Services.</p>
            </a>
            <a href="stream_details.php?id=diploma" class="card">
                <div class="card-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <h3>Diploma Courses</h3>
                <p>Polytechnic, Hotel Management, Animation.</p>
            </a>
            <a href="stream_details.php?id=iti" class="card">
                <div class="card-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <h3>ITI / Vocational</h3>
                <p>Electrician, Fitter, Draftsman, Mechanic.</p>
            </a>
            <a href="stream_details.php?id=professional" class="card">
                <div class="card-icon"><i class="fa-solid fa-briefcase"></i></div>
                <h3>Professional Courses</h3>
                <p>Digital Marketing, Data Science, Coding Bootcamps.</p>
            </a>
        </div>
    </div>
</section>

<!-- Hobbies to Career Mapping -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <h2>Turn Your Hobby Into A Career</h2>
            <p>Match what you love doing with potential career options.</p>
        </div>
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="hobby-card">
                <i class="fa-solid fa-pencil"></i>
                <div class="mapping">
                    <h4>Drawing / Sketching</h4>
                </div>
                <i class="fa-solid fa-arrow-right arrow-icon"></i>
                <div class="mapping">
                    <p>Graphic Designer / Architect / Animator</p>
                </div>
            </div>
            <div class="hobby-card">
                <i class="fa-solid fa-code"></i>
                <div class="mapping">
                    <h4>Gaming / Computers</h4>
                </div>
                <i class="fa-solid fa-arrow-right arrow-icon"></i>
                <div class="mapping">
                    <p>Software Developer / Game Designer</p>
                </div>
            </div>
            <div class="hobby-card">
                <i class="fa-solid fa-comments"></i>
                <div class="mapping">
                    <h4>Talking / Debating</h4>
                </div>
                <i class="fa-solid fa-arrow-right arrow-icon"></i>
                <div class="mapping">
                    <p>Lawyer / PR Manager / Sales Expert</p>
                </div>
            </div>
            <div class="hobby-card">
                <i class="fa-solid fa-heart-pulse"></i>
                <div class="mapping">
                    <h4>Helping People</h4>
                </div>
                <i class="fa-solid fa-arrow-right arrow-icon"></i>
                <div class="mapping">
                    <p>Doctor / Nurse / Social Worker</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Step-by-Step Path Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Step-by-Step Career Paths</h2>
            <p>A quick roadmap of how students generally progress in major fields.</p>
        </div>
        <div class="timeline">
            <!-- Science Path -->
            <div class="timeline-item left">
                <div class="timeline-content">
                    <h3>Science (Engineering) Pathway</h3>
                    <p><b>Step 1:</b> 11-12th PCM</p>
                    <p><b>Step 2:</b> Clear JEE / CET</p>
                    <p><b>Step 3:</b> B.E / B.Tech (4 Years)</p>
                    <p><b>Goal:</b> Software, Mechanical, MNC Job</p>
                </div>
            </div>
            <!-- Commerce Path -->
            <div class="timeline-item right">
                <div class="timeline-content">
                    <h3>Commerce (Management) Pathway</h3>
                    <p><b>Step 1:</b> 11-12th Commerce</p>
                    <p><b>Step 2:</b> B.Com / BBA (3 Years)</p>
                    <p><b>Step 3:</b> CAT / MBA (2 Years)</p>
                    <p><b>Goal:</b> Corporate Manager, Marketing, Finance</p>
                </div>
            </div>
            <!-- Arts Path -->
            <div class="timeline-item left">
                <div class="timeline-content">
                    <h3>Arts (Civil Services) Pathway</h3>
                    <p><b>Step 1:</b> 11-12th Arts</p>
                    <p><b>Step 2:</b> B.A Degree (3 Years)</p>
                    <p><b>Step 3:</b> UPSC Preparation & Exam</p>
                    <p><b>Goal:</b> IAS, IPS, Government Officer</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Common doubts students have after 10th and 12th.</p>
        </div>
        <div class="faq-container">
            <?php
            require 'includes/db.php';
            $stmt = $pdo->query("SELECT * FROM faqs ORDER BY id ASC LIMIT 5");
            while ($row = $stmt->fetch()) {
                echo '<div class="faq-item">';
                echo '<div class="faq-question">' . htmlspecialchars($row['question']) . ' <i class="fa-solid fa-plus"></i></div>';
                echo '<div class="faq-answer"><p>' . nl2br(htmlspecialchars($row['answer'])) . '</p></div>';
                echo '</div>';
            }
            ?>
            <div style="text-align: center; margin-top: 20px;">
                <a href="faq.php" class="btn btn-outline">View All FAQs</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>