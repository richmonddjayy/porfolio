<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../classes/Project.php';

$db = (new Database())->getConnection();
$project = new Project($db);
$action = $_GET['action'] ?? $_POST['action'] ?? 'read';

try {
    if ($action === 'read') {
        $profile_id = $_GET['profile_id'] ?? 1;
        $rows = $project->getProjects($profile_id);
        echo json_encode(['status'=>'success','data'=>$rows]);
    } elseif ($action === 'add') {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);
        $id = $project->addProject($data);
        echo json_encode(['status'=>'success','id'=>$id]);
    } elseif ($action === 'update') {
        $data = $_POST ?: json_decode(file_get_contents('php://input'), true);
        $ok = $project->updateProject($data);
        echo json_encode(['status'=>$ok ? 'success':'error','updated'=>$ok]);
    } elseif ($action === 'delete') {
        $id = $_GET['id'] ?? ($_POST['id'] ?? null);
        $ok = $project->deleteProject($id);
        echo json_encode(['status'=>$ok ? 'success':'error','deleted'=>$ok]);
    } else {
        http_response_code(400);
        echo json_encode(['status'=>'error','message'=>'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
