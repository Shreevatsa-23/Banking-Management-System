<?php
require 'config.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $loan_id=(int)($_POST['loan_id']??0); $action=$_POST['action']??'';
    try {
        $conn->begin_transaction();
        $stmt=$conn->prepare("SELECT id,customer_id,amount,status FROM loans WHERE id=? FOR UPDATE"); $stmt->bind_param('i',$loan_id); $stmt->execute(); $loan=$stmt->get_result()->fetch_assoc();
        if(!$loan || $loan['status']!=='Pending') throw new Exception('Loan not found or already processed.');
        if($action==='approve') {
            $stmt=$conn->prepare("UPDATE customers SET balance=balance+? WHERE id=?"); $stmt->bind_param('di',$loan['amount'],$loan['customer_id']); $stmt->execute();
            $status='Approved';
        } elseif($action==='reject') { $status='Rejected'; } else throw new Exception('Invalid action.');
        $stmt=$conn->prepare("UPDATE loans SET status=?,processed_at=NOW() WHERE id=?"); $stmt->bind_param('si',$status,$loan_id); $stmt->execute();
        $conn->commit(); flash("Loan application $status.");
    } catch(Throwable $e) { $conn->rollback(); flash($e->getMessage(),'error'); }
    header('Location: admin_dashboard.php'); exit;
}
$customers=$conn->query("SELECT id,name,email,account_number,balance,created_at FROM customers ORDER BY created_at DESC");
$loans=$conn->query("SELECT l.*,c.name,c.account_number FROM loans l JOIN customers c ON c.id=l.customer_id ORDER BY l.applied_at DESC");
$transactions=$conn->query("SELECT t.*,s.name sender,r.name receiver FROM transactions t JOIN customers s ON s.id=t.sender_id JOIN customers r ON r.id=t.receiver_id ORDER BY t.created_at DESC LIMIT 20");
$page_title='Admin Dashboard'; require 'header.php'; ?>
<div class="welcome"><div><p class="eyebrow">ADMINISTRATION</p><h1>Admin Dashboard</h1><p class="muted">Manage customers, loan applications and transactions.</p></div></div>
<h2>Customers</h2><div class="panel table-wrap"><table><tr><th>Name</th><th>Email</th><th>Account</th><th>Balance</th><th>Joined</th></tr><?php while($c=$customers->fetch_assoc()): ?><tr><td><?=e($c['name'])?></td><td><?=e($c['email'])?></td><td><?=e($c['account_number'])?></td><td>₹<?=number_format($c['balance'],2)?></td><td><?=e(date('d M Y',strtotime($c['created_at'])))?></td></tr><?php endwhile; ?></table></div>
<h2>Loan Applications</h2><div class="panel table-wrap"><table><tr><th>Customer</th><th>Account</th><th>Amount</th><th>Purpose</th><th>Status / Action</th></tr><?php while($l=$loans->fetch_assoc()): ?><tr><td><?=e($l['name'])?></td><td><?=e($l['account_number'])?></td><td>₹<?=number_format($l['amount'],2)?></td><td><?=e($l['purpose'])?></td><td><?php if($l['status']==='Pending'): ?><form class="inline" method="post"><input type="hidden" name="loan_id" value="<?=$l['id']?>"><button class="btn tiny" name="action" value="approve">Approve</button><button class="btn tiny danger" name="action" value="reject">Reject</button></form><?php else: ?><span class="badge"><?=e($l['status'])?></span><?php endif; ?></td></tr><?php endwhile; ?></table></div>
<h2>Recent Transactions</h2><div class="panel table-wrap"><table><tr><th>Date</th><th>Sender</th><th>Receiver</th><th>Amount</th><th>Description</th></tr><?php while($t=$transactions->fetch_assoc()): ?><tr><td><?=e(date('d M Y H:i',strtotime($t['created_at'])))?></td><td><?=e($t['sender'])?></td><td><?=e($t['receiver'])?></td><td>₹<?=number_format($t['amount'],2)?></td><td><?=e($t['description'])?></td></tr><?php endwhile; ?></table></div>
<?php require 'footer.php'; ?>