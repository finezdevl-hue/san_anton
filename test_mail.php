<?php
$_POST['name'] = 'Test';
$_POST['phone'] = '123';
$_POST['email'] = 'test@test.com';
$_POST['service'] = 'Test Service';
$_POST['location'] = 'Test Location';
$_POST['message'] = 'Test Message';

include 'mailapi/contactmail.php';
echo "Done";
?>
