<?php
/**
 * JSON Response Helper for AJAX / API Endpoints
 */

function json_response($status, $message, $data = [], $http_code = 200) {
    http_response_code($http_code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data
    ]);
    exit();
}

function json_error($message, $http_code = 400, $data = []) {
    json_response('error', $message, $data, $http_code);
}

function json_success($data = [], $message = 'Success') {
    json_response('success', $message, $data, 200);
}
