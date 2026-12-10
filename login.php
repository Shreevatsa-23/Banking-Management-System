<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
    $stmt=$conn->prepare("SELECT id,name,password FROM customers WHERE email=?"); $stmt->bind_param('s',$email); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password,$user['password'])) { session_regenerate_id(true); $_SESSION['customer_id']=$user['id']; $_SESSION['customer_name']=$user['name']; header('Location: dashboard.php'); exit; }
    flash('Invalid email or password.','error');
}
$page_title='Customer Login'; require 'header.php'; ?>
<div class="auth panel"><h2>Customer Login</h2><p class="muted">Access your SecureBank account.</p><form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn full">Login</button></form><p>New customer? <a href="register.php">Create an account</a></p></div>
<?php require 'footer.php'; ?>