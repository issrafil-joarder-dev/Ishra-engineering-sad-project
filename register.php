<?php
include 'config.php';
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS website_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$success='';
$error='';
if(isset($_POST['register_user'])){
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $check = mysqli_query($conn, "SELECT id FROM website_users WHERE email='$email'");
    if(mysqli_num_rows($check)>0){
        $error='This email is already registered.';
    }else{
        mysqli_query($conn, "INSERT INTO website_users(full_name,email,phone,password) VALUES('$name','$email','$phone','$password')");
        $success='Registration completed successfully.';
    }
}
include 'header.php';
?>

<section class="page-hero premium-page-hero" style="background-image:url('assets/images/service-ac.webp');">
    <div class="page-overlay"></div>
    <div class="container page-hero-content" data-reveal>
        <p class="section-tag light">Register</p>
        <h1>User Registration</h1>
        <p>Create a simple user account so visitors can be part of the website experience.</p>
    </div>
</section>

<section class="section section-layered">
    <div class="container register-shell" data-reveal>
        <div class="modern-contact glass-panel register-card">
            <p class="section-tag">Create Account</p>
            <h2>Register As A Website User</h2>
            <?php if($success!=''){ echo "<div class='success-box'>$success</div>"; } ?>
            <?php if($error!=''){ echo "<div class='error-box'>$error</div>"; } ?>
            <form method="post" class="feedback-form">
                <input type="text" name="full_name" placeholder="Full name" required>
                <input type="email" name="email" placeholder="Email address" required>
                <input type="text" name="phone" placeholder="Phone number" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="register_user" class="btn magnetic">Register Now</button>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
