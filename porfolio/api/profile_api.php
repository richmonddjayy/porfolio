<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../classes/Profile.php';

$db = (new Database())->getConnection();
$profile = new Profile($db);

$action = $_GET['action'] ?? $_POST['action'] ?? 'read';

try {
    if ($action === 'read') {
        $result = $profile->getProfile(1);
        echo json_encode(['status'=>'success','data'=>$result]);
    } elseif ($action === 'update') {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);
        $ok = $profile->updateProfile($data);
        echo json_encode(['status'=> $ok ? 'success':'error', 'updated'=>$ok]);
    } elseif ($action === 'add') {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);
        $id = $profile->addProfile($data);
        echo json_encode(['status'=>'success','id'=>$id]);
    } else {
        http_response_code(400);
        echo json_encode(['status'=>'error','message'=>'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
