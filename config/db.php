<?php
$db = new mysqli("localhost", "root", "", "dochelp");
if ($db->connect_error) {
    die("Database connection failed: " . $db->connect_error);
}