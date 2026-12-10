<?php
    require_once 'result.php';
    $msg = $_POST['msg'];

    if ($msg == "Email") {
        $notification = new EmailNotification();
    } elseif ($msg == "SMS") {
        $notification = new SMSNotification();
    } else {
        echo "Loại thông báo không hợp lệ.";
        exit;
    }
    $notification->send($msg);