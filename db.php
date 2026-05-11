<?php
require 'vendor/autoload.php'; // Required if you're using Composer

$client = new MongoDB\Client("mongodb://localhost:27017");
$db = $client->campus_portal; // Use your actual database name
?>
