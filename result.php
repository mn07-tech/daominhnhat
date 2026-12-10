<?php
    interface Notification {
        public function send(string $msg): void;
    }

    class EmailNotification implements Notification {
        public function send(string $msg): void {
            echo "Bạn nhận thông báo từ: " . $msg;
        }
    }
    class SMSNotification implements Notification {
        public function send(string $msg): void {
            echo "Bạn nhận thông báo từ: " . $msg;
        }
    }