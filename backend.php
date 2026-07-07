<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "bank_system";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if(isset($_POST['action'])) {
    $action = $_POST['action'];

    // Add Customer
    if($action == "add_customer") {
        $name = $_POST['name'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $conn->query("INSERT INTO customers (customer_name,address,phone,email) VALUES ('$name','$address','$phone','$email')");
        echo "Customer Added!";
    }

    // Add Account
    if($action == "add_account") {
        $customer_id = $_POST['customer_id'];
        $type = $_POST['account_type'];
        $balance = $_POST['balance'];
        $conn->query("INSERT INTO accounts (customer_id,account_type,balance) VALUES ('$customer_id','$type','$balance')");
        echo "Account Added!";
    }

    // Add Transaction
    if($action == "add_transaction") {
        $account_id = $_POST['account_id'];
        $type = $_POST['transaction_type'];
        $amount = $_POST['amount'];

        // Update balance
        $row = $conn->query("SELECT balance FROM accounts WHERE account_id='$account_id'")->fetch_assoc();
        $balance = $row['balance'];
        if($type=="Deposit") { $balance += $amount; }
        else { $balance -= $amount; }
        $conn->query("UPDATE accounts SET balance='$balance' WHERE account_id='$account_id'");
        $conn->query("INSERT INTO transactions (account_id,transaction_type,amount) VALUES ('$account_id','$type','$amount')");
        echo "Transaction Completed!";
    }

    // Add Loan
    if($action == "add_loan") {
        $customer_id = $_POST['customer_id'];
        $amount = $_POST['loan_amount'];
        $conn->query("INSERT INTO loans (customer_id,loan_amount) VALUES ('$customer_id','$amount')");
        echo "Loan Requested!";
    }

    // Get Customers
    if($action == "get_customers") {
        $result = $conn->query("SELECT * FROM customers");
        $data = []; while($row=$result->fetch_assoc()) { $data[]=$row; }
        echo json_encode($data);
    }

    // Get Accounts
    if($action == "get_accounts") {
        $result = $conn->query("SELECT a.account_id, c.customer_name, a.account_type, a.balance 
                                FROM accounts a JOIN customers c ON a.customer_id=c.customer_id");
        $data = []; while($row=$result->fetch_assoc()) { $data[]=$row; }
        echo json_encode($data);
    }

    // Get Transactions
    if($action == "get_transactions") {
        $result = $conn->query("SELECT t.transaction_id, a.account_id, t.transaction_type, t.amount, t.transaction_date
                                FROM transactions t JOIN accounts a ON t.account_id=a.account_id");
        $data = []; while($row=$result->fetch_assoc()) { $data[]=$row; }
        echo json_encode($data);
    }

    // Get Loans
    if($action == "get_loans") {
        $result = $conn->query("SELECT l.loan_id, c.customer_name, l.loan_amount, l.status 
                                FROM loans l JOIN customers c ON l.customer_id=c.customer_id");
        $data = []; while($row=$result->fetch_assoc()) { $data[]=$row; }
        echo json_encode($data);
    }
}
?>
