<?php
class ApiController extends Controller
{
    public function orders(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
            http_response_code(405); header('Allow: GET'); echo json_encode(['error'=>'Method Not Allowed']); return;
        }
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = str_starts_with($header,'Bearer ') ? substr($header,7) : '';
        if (!hash_equals(API_TOKEN, $token)) {
            http_response_code(401); echo json_encode(['error'=>'Unauthorized']); return;
        }
        $orders=(new Order())->getAll();
        echo json_encode(['data'=>$orders,'count'=>count($orders)],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
    }
}
