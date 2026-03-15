<?php
class Response {
    public static function success($data = null, $message = "Berhasil", $code = 200) {
        http_response_code($code);
        echo json_encode(['status' => 'success', 'message' => $message, 'data' => $data]);
        exit();
    }
    public static function error($message = "Terjadi kesalahan", $code = 400) {
        http_response_code($code);
        echo json_encode(['status' => 'error', 'message' => $message, 'data' => null]);
        exit();
    }
}
?>
