<?php
$db = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
$db->exec('CREATE DATABASE IF NOT EXISTS tama_tech_parts_db');
echo "Database created successfully.\n";
