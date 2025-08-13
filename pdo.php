<?php
require 'functions.php';
require 'Database.php';

$config = require 'config.php';

$db = new Database($config['database']);

$test = $db->query("SELECT * FROM student_list")->fetchAll();

foreach($test as $user) {
    dd($test);
}