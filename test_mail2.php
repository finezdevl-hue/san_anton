<?php
$_POST['name'] = 'John';
$_POST['phone'] = '1234567890';
$_POST['email'] = 'test@test.com';
$_POST['service'] = 'Table Reservation';
$_POST['location'] = 'San Anton';
$_POST['message'] = 'Test msg';
$_POST['res_date'] = '2026-06-01';
$_POST['res_time'] = '19:00';
$_POST['guests'] = '2';

include 'mailapi/contactmail.php';
echo "\nDone";
?>
