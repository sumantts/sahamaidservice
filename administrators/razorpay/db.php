<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "razorpay_demo"
);

if ($conn->connect_error) {
    die("Database connection failed");
}