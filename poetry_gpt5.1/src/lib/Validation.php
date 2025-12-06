<?php
class Validation {
    public static function required(string $value): bool {
        return trim($value) !== '';
    }

    public static function maxLen(string $value, int $len): bool {
        return mb_strlen($value) <= $len;
    }

    public static function errors(array $data, array $rules): array {
        $errors = [];
        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? '';
            foreach ($ruleSet as $rule => $param) {
                if ($rule === 'required' && !self::required($value)) {
                    $errors[$field][] = 'Обовʼязкове поле';
                }
                if ($rule === 'max' && !self::maxLen($value, $param)) {
                    $errors[$field][] = "Макс. {$param} символів";
                }
            }
        }
        return $errors;
    }
}