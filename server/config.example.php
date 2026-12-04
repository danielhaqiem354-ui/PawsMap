<?php
$db = new mysqli('localhost', 'root', '', 'pawsmap');
if ($db->connect_error) { http_response_code(500); die('DB error'); }