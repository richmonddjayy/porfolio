<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../classes/Hobby.php';

$db = (new Database())->getConnection();
$hobby = new Hobby($db);
$action = $_GET['action'] ?? $_POST['action'] ?? 'read';

try {
    if ($action === 'read') {
        $rows = $hobby->getHobbies($_GET['profile_id'] ?? 1);
        echo json_encode(['status'=>'success','data'=>$rows]);
    } elseif ($action === 'add') {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);
        $id = $hobby->addHobby($data);
        echo json_encode(['status'=>'success','id'=>$id]);
    } elseif ($action === 'update') {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);
        $ok = $hobby->updateHobby($data);
        echo json_encode(['status'=>$ok ? 'success':'error','updated'=>$ok]);
    } elseif ($action === 'delete') {
        $id = $_GET['id'] ?? ($_POST['id'] ?? null);
        $ok = $hobby->deleteHobby($id);
        echo json_encode(['status'=>$ok ? 'success':'error','deleted'=>$ok]);
    } else {
        http_response_code(400);
        echo json_encode(['status'=>'error','message'=>'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
