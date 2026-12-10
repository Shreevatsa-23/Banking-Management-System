<?php
require 'config.php'; require_login(); $id=(int)$_SESSION['customer_id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $receiver_account=strtoupper(trim($_POST['receiver_account']??'')); $amount=(float)($_POST['amount']??0); $description=trim($_POST['description']??'Money transfer');
    if ($amount<=0 || $amount>1000000) flash('Enter a valid transfer amount.','error');
    else {
        try {
            $conn->begin_transaction();
            $stmt=$conn->prepare("SELECT id,balance FROM customers WHERE id=? FOR UPDATE"); $stmt->bind_param('i',$id); $stmt->execute(); $sender=$stmt->get_result()->fetch_assoc();
            $stmt=$conn->prepare("SELECT id FROM customers WHERE account_number=?"); $stmt->bind_param('s',$receiver_account); $stmt->execute(); $receiver=$stmt->get_result()->fetch_assoc();
            if (!$receiver) throw new Exception('Receiver account was not found.');
            if ((int)$receiver['id']===$id) throw new Exception('You cannot transfer money to your own account.');
            if ($sender['balance']<$amount) throw new Exception('Insufficient account balance.');
            $rid=(int)$receiver['id'];
            $stmt=$conn->prepare("UPDATE customers SET balance=balance-? WHERE id=?"); $stmt->bind_param('di',$amount,$id); $stmt->execute();
            $stmt=$conn->prepare("UPDATE customers SET balance=balance+? WHERE id=?"); $stmt->bind_param('di',$amount,$rid); $stmt->execute();
            $type='transfer';
            $stmt=$conn->prepare("INSERT INTO transactions(sender_id,receiver_id,amount,transaction_type,description) VALUES(?,?,?,?,?)"); $stmt->bind_param('iidss',$id,$rid,$amount,$type,$description); $stmt->execute();
            $conn->commit(); flash('Transfer completed successfully.');
        } catch (Throwable $e) { $conn->rollback(); flash($e->getMessage(),'error'); }
    }
}
$page_title='Transfer Money'; require 'header.php'; ?>
<div class="form-page panel"><h2>Transfer Money</h2><p class="muted">Send money to another SecureBank account.</p><form method="post"><label>Receiver account number</label><input name="receiver_account" placeholder="SB12345678" required><label>Amount (₹)</label><input type="number" name="amount" min="1" step="0.01" required><label>Description</label><input name="description" maxlength="180" value="Money transfer"><button class="btn">Transfer securely</button></form></div>
<?php require 'footer.php'; ?>