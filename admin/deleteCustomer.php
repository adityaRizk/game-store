<?php
require 'Customer.php'; 

$customer = new Customer;
$customer->delete($_GET['id']);

?>