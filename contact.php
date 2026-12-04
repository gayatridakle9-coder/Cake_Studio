<?php
require "config/db.php";$page_title="Contact | Cake Studio";$sent=false;
if($_SERVER['REQUEST_METHOD']==='POST'){$name=trim($_POST['name']);$email=trim($_POST['email']);$message=trim($_POST['message']);
if($name&&filter_var($email,FILTER_VALIDATE_EMAIL)&&$message){$sent=true;}}
require "includes/header.php";
?>
<div class="page-banner"><div class="container"><h1>Contact Us</h1><p>We would love to hear from you.</p></div></div>
<div class="container section"><div class="row g-5"><div class="col-md-6"><h2>Let's talk cake!</h2><p class="text-muted">For custom cake enquiries, orders or general questions, send us a message.</p><p>📞 +91 98765 43210</p><p>✉️ hello@cakestudio.com</p></div><div class="col-md-6"><?php if($sent): ?><div class="alert alert-success">Thank you! Your message has been received.</div><?php endif; ?><form method="post"><input class="form-control mb-3" name="name" placeholder="Your name" required><input class="form-control mb-3" name="email" type="email" placeholder="Email" required><textarea class="form-control mb-3" name="message" rows="5" placeholder="Message" required></textarea><button class="btn btn-brand">Send Message</button></form></div></div></div>
<?php require "includes/footer.php"; ?>
