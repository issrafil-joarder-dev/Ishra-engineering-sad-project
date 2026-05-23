<?php
include 'config.php';
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS feedback_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message_type VARCHAR(30) NOT NULL,
    rating INT DEFAULT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$success = '';
if(isset($_POST['submit_feedback'])){
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $type = mysqli_real_escape_string($conn, $_POST['message_type']);
    $rating = (int)$_POST['rating'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "INSERT INTO feedback_messages(full_name,email,message_type,rating,message) VALUES('$name','$email','$type',$rating,'$message')");
    $success = 'Thank you. Your feedback/comment has been submitted successfully.';
}

$all_feedback = mysqli_query($conn, "SELECT * FROM feedback_messages ORDER BY id DESC LIMIT 8");
include 'header.php';
?>

<section class="page-hero premium-page-hero" style="background-image:url('assets/images/service-purifier.png');">
    <div class="page-overlay"></div>
    <div class="container page-hero-content" data-reveal>
        <p class="section-tag light">Feedback</p>
        <h1>Customer Feedback & User Comments</h1>
        <p>Let customers share their experience, comments and suggestions directly through the website.</p>
    </div>
</section>

<section class="section section-soft">
    <div class="container two-col feedback-layout">
        <div class="modern-contact glass-panel" data-reveal>
            <p class="section-tag">Submit Feedback</p>
            <h2>Share Your Opinion</h2>
            <?php if($success!=''){ echo "<div class='success-box'>$success</div>"; } ?>
            <form method="post" class="feedback-form">
                <input type="text" name="full_name" placeholder="Your full name" required>
                <input type="email" name="email" placeholder="Your email address" required>
                <select name="message_type" required>
                    <option value="Feedback">Feedback</option>
                    <option value="Comment">Comment</option>
                    <option value="Suggestion">Suggestion</option>
                    <option value="Service Review">Service Review</option>
                </select>
                <select name="rating">
                    <option value="5">5 Star</option>
                    <option value="4">4 Star</option>
                    <option value="3">3 Star</option>
                    <option value="2">2 Star</option>
                    <option value="1">1 Star</option>
                </select>
                <textarea name="message" rows="6" placeholder="Write your feedback or comment" required></textarea>
                <button type="submit" name="submit_feedback" class="btn magnetic">Submit Now</button>
            </form>
        </div>

        <div class="comments-panel" data-reveal>
            <p class="section-tag">Recent Messages</p>
            <h2>What Users Say</h2>
            <div class="comment-list">
                <?php while($row = mysqli_fetch_assoc($all_feedback)){ ?>
                    <div class="comment-card">
                        <div class="comment-top">
                            <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
                            <span><?php echo htmlspecialchars($row['message_type']); ?> • <?php echo (int)$row['rating']; ?>/5</span>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
