<?php
require 'config.php'; require_login(); $id=(int)$_SESSION['customer_id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $amount=(float)($_POST['amount']??0); $purpose=trim($_POST['purpose']??'');
    if ($amount<1000 || $amount>5000000 || $purpose==='') flash('Loan amount must be between ₹1,000 and ₹50,00,000. Enter a purpose.','error');
    else { $stmt=$conn->prepare("INSERT INTO loans(customer_id,amount,purpose,status) VALUES(?,?,?,'Pending')"); $stmt->bind_param('ids',$id,$amount,$purpose); $stmt->execute(); flash('Loan application submitted for admin review.'); }
}
$stmt=$conn->prepare("SELECT * FROM loans WHERE customer_id=? ORDER BY applied_at DESC"); $stmt->bind_param('i',$id); $stmt->execute(); $loans=$stmt->get_result();
$page_title='Loan Services'; require 'header.php'; ?>
<div class="grid two"><section class="panel"><h2>Apply for a Loan</h2><form method="post"><label>Loan amount (₹)</label><input type="number" name="amount" min="1000" max="5000000" step="0.01" required><label>Purpose</label><textarea name="purpose" rows="4" required placeholder="Explain why you need the loan"></textarea><button class="btn">Submit application</button></form></section><section class="panel"><h3>Loan application status</h3><?php if(!$loans->num_rows): ?><p class="muted">You have not applied for a loan.</p><?php endif; ?><?php while($l=$loans->fetch_assoc()): ?><div class="loan-item"><b>₹<?=number_format($l['amount'],2)?></b><span class="badge"><?=e($l['status'])?></span><p><?=e($l['purpose'])?></p><small><?=e(date('d M Y',strtotime($l['applied_at'])))?></small></div><?php endwhile; ?></section></div>
<?php require 'footer.php'; ?>