<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $phone=trim($_POST['phone']??'');
    $password=$_POST['password']??''; $confirm=$_POST['confirm_password']??'';
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<6 || $password!==$confirm) {
        flash('Enter valid details. Password must be at least 6 characters and both passwords must match.','error');
    } else {
        $stmt=$conn->prepare("SELECT id FROM customers WHERE email=?"); $stmt->bind_param('s',$email); $stmt->execute();
        if ($stmt->get_result()->num_rows) flash('An account with this email already exists.','error');
        else {
            $hash=password_hash($password,PASSWORD_DEFAULT); $account='SB'.str_pad((string)random_int(10000000,99999999),8,'0',STR_PAD_LEFT);
            $balance=1000.00;
            $stmt=$conn->prepare("INSERT INTO customers(name,email,phone,password,balance,account_number) VALUES(?,?,?,?,?,?)");
            $stmt->bind_param('ssssds',$name,$email,$phone,$hash,$balance,$account); $stmt->execute();
            flash('Registration successful. Please log in.'); header('Location: login.php'); exit;
        }
    }
}
$page_title='Register'; require 'header.php'; ?>
<div class="auth panel"><h2>Create Customer Account</h2><p class="muted">Fill in your details to get started.</p>
<form method="post"><label>Full name</label><input name="name" required value="<?=e($_POST['name']??'')?>"><label>Email</label><input type="email" name="email" required value="<?=e($_POST['email']??'')?>"><label>Phone number</label><input name="phone" required><label>Password</label><input type="password" name="password" minlength="6" required><label>Confirm password</label><input type="password" name="confirm_password" required><button class="btn full">Register</button></form><p>Already registered? <a href="login.php">Login</a></p></div>
<?php require 'footer.php'; ?>