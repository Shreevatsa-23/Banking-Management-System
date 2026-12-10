<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    $stmt=$conn->prepare("SELECT id,username,password FROM admins WHERE username=?"); $stmt->bind_param('s',$username); $stmt->execute(); $admin=$stmt->get_result()->fetch_assoc();
    if($admin && password_verify($password,$admin['password'])) { session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['username']; header('Location: admin_dashboard.php'); exit; }
    flash('Invalid admin username or password.','error');
}
$page_title='Admin Login'; require 'header.php'; ?>
<div class="auth panel"><h2>Administrator Login</h2><form method="post"><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" required><button class="btn full">Login as admin</button></form><p class="muted">Demo credentials are provided in README.txt.</p></div><?php require 'footer.php'; ?>