<?php
/**
 * Input Validator Helper
 * Section 29 PRD
 */

function validate_required($fields, $data) {
    $errors = [];
    foreach ($fields as $field => $label) {
        if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
            $errors[$field] = "{$label} wajib diisi.";
        }
    }
    return $errors;
}

function validate_numeric($val, $label = 'Nilai') {
    if (!is_numeric($val) || $val < 0) {
        return "{$label} harus berupa angka positif.";
    }
    return null;
}

function validate_integer($val, $label = 'Jumlah') {
    if (!filter_var($val, FILTER_VALIDATE_INT) || (int)$val < 0) {
        return "{$label} harus berupa bilangan bulat positif.";
    }
    return null;
}

function validate_email($email) {
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Format email tidak valid.";
    }
    return null;
}
