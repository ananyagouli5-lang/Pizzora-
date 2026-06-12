<?php
session_start();
include("db.php");//Validates and saves order to database
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name =
    trim($_POST["username"]);

    $mobile =
    trim($_POST["mobile"]);

    $address =
    trim($_POST["address"]);

    $payment =
    trim($_POST["payment"]);

    $order_items =
    $_POST["order_items"];

    $total_amount =
    $_POST["total_amount"];
    
    $discount =
    $_POST['discount_amount'];
    
    $discount_amount =
    isset($_POST["discount_amount"])
    ? $_POST["discount_amount"]
    : 0;
    // Validation
    if(
        empty($name) ||
        empty($mobile) ||
        empty($address) ||
        empty($payment)
    )
    {
        die("All fields are required.");
    }
    // Prepared Statement//to prevent SQL injection,to improve security
    $stmt =
    mysqli_prepare(
        $conn,
        "INSERT INTO orders
        (
            customer_name,
            mobile,
            address,
            payment_method,
            order_items,
            total_amount
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?
        )"
    );
    mysqli_stmt_bind_param( //bind parameters
        $stmt,
        "sssssd",//string double integer
        $name,
        $mobile,
        $address,
        $payment,
        $order_items,
        $total_amount
    );
    if(mysqli_stmt_execute($stmt)) //runs sql query
    {
        $_SESSION['last_order_total']
        = $total_amount;

        $_SESSION['last_discount']
        = $discount_amount;

        header(
            "Location: success.php"
        );
        exit();
    }
    else//false
    {
        echo
        "Database Error: "
        .
        mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>