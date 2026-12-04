<?php
require 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = [];
    $res = $db->query("SELECT * FROM reports ORDER BY id DESC");
    while ($r = $res->fetch_assoc()) {
        $r['id'] = (int)$r['id'];
        $r['latitude'] = (float)$r['latitude'];
        $r['longitude'] = (float)$r['longitude'];
        $rows[] = $r;
    }
    echo json_encode($rows);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    $cats = ['Needs Help', 'Feeding Spot', 'Up for Adoption'];

    $username = trim($d['username'] ?? '');
    $category = $d['category'] ?? '';
    $desc     = trim($d['description'] ?? '');
    $lat      = $d['latitude'] ?? null;
    $lng      = $d['longitude'] ?? null;
    $device   = trim($d['device_info'] ?? '');

    if ($username === '' || $desc === '' || !in_array($category, $cats)
        || !is_numeric($lat) || !is_numeric($lng)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid data']);
        exit;
    }

    $stmt = $db->prepare("INSERT INTO reports (username, category, description, latitude, longitude, device_info) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param('sssdds', $username, $category, $desc, $lat, $lng, $device);
    $stmt->execute();

    $id = $db->insert_id;
    $r = $db->query("SELECT * FROM reports WHERE id=$id")->fetch_assoc();
    $r['id'] = (int)$r['id'];
    $r['latitude'] = (float)$r['latitude'];
    $r['longitude'] = (float)$r['longitude'];
    http_response_code(201);
    echo json_encode($r);
}