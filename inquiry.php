<?php include 'includes/header.php'; ?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Submit an Inquiry</h2>
            <p>Need more specific career guidance? Drop your details and our counselors will assist you.</p>
        </div>

        <div class="form-container">
            <form method="POST" action="process_inquiry.php">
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
                    <label class="form-label">Inquiry For *</label>
                    <select name="inquiry_for" class="form-control" required>
                        <option value="" disabled selected>Select Category</option>
                        <option value="After 10th">After 10th</option>
                        <option value="After 12th">After 12th</option>
                        <option value="Diploma">Diploma Courses</option>
                        <option value="ITI/Vocational">ITI / Vocational</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Your Message / Doubt (Optional)</label>
                    <textarea name="message" class="form-control" rows="4"
                        placeholder="I am confused between Diploma and 11-12th..."></textarea>
                </div>
                <input type="hidden" name="source" value="page">
                <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Inquiry</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>