<?php
require 'config.php'; require_login(); $id=(int)$_SESSION['customer_id'];
$stmt=$conn->prepare("SELECT t.*,s.name sender_name,s.account_number sender_account,r.name receiver_name,r.account_number receiver_account FROM transactions t JOIN customers s ON s.id=t.sender_id JOIN customers r ON r.id=t.receiver_id WHERE t.sender_id=? OR t.receiver_id=? ORDER BY t.created_at DESC"); $stmt->bind_param('ii',$id,$id); $stmt->execute(); $rows=$stmt->get_result();
$page_title='Transactions'; require 'header.php'; ?>
<div class="welcome"><div><h1>Transaction History</h1><p class="muted">Incoming and outgoing account activity.</p></div></div>
<div class="panel table-wrap"><table><thead><tr><th>Date</th><th>Transaction</th><th>Account</th><th>Description</th><th>Amount</th></tr></thead><tbody>
<?php if(!$rows->num_rows): ?><tr><td colspan="5">No transactions found.</td></tr><?php endif; ?>
<?php while($t=$rows->fetch_assoc()): $out=(int)$t['sender_id']===$id; ?><tr><td><?=e(date('d M Y, h:i A',strtotime($t['created_at'])))?></td><td><span class="badge"><?= $out?'Sent':'Received' ?></span></td><td><?=e($out?$t['receiver_account']:$t['sender_account'])?></td><td><?=e($t['description'])?></td><td class="<?=$out?'negative':'positive'?>"><?=$out?'-':'+'?>₹<?=number_format($t['amount'],2)?></td></tr><?php endwhile; ?>
</tbody></table></div><?php require 'footer.php'; ?>