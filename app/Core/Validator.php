<?php

declare(strict_types=1);

namespace App\Core;

class Validator
{
    /**
     * Rules: required, email, min:n, max:n, minlen:n, maxlen:n, numeric, integer,
     * in:a,b,c, date, after:field, confirmed, password, phone.
     */
    public static function validate(array $data, array $rules, array $labels = []): array
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $label = $labels[$field] ?? ucwords(str_replace('_', ' ', $field));
            $value = $data[$field] ?? null;
            $isEmpty = $value === null || (is_string($value) && trim($value) === '');

            foreach (explode('|', $fieldRules) as $rule) {
                [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, null);
                $failed = null;

                switch ($name) {
                    case 'required':
                        if ($isEmpty) {
                            $failed = $label . ' wajib diisi.';
                        }
                        break;
                    case 'email':
                        if (!$isEmpty && !filter_var((string) $value, FILTER_VALIDATE_EMAIL)) {
                            $failed = 'Format email tidak valid.';
                        }
                        break;
                    case 'phone':
                        if (!$isEmpty && !preg_match('/^(\+62|62|0)8[0-9]{7,12}$/', preg_replace('/[\s\-]/', '', (string) $value))) {
                            $failed = 'Nomor HP tidak valid. Gunakan format 08xxxxxxxxxx.';
                        }
                        break;
                    case 'min':
                        if (!$isEmpty && is_numeric($value) && (float) $value < (float) $parameter) {
                            $failed = $label . ' minimal ' . $parameter . '.';
                        }
                        break;
                    case 'max':
                        if (!$isEmpty && is_numeric($value) && (float) $value > (float) $parameter) {
                            $failed = $label . ' maksimal ' . $parameter . '.';
                        }
                        break;
                    case 'minlen':
                        if (!$isEmpty && mb_strlen((string) $value) < (int) $parameter) {
                            $failed = $label . ' minimal ' . $parameter . ' karakter.';
                        }
                        break;
                    case 'maxlen':
                        if (!$isEmpty && mb_strlen((string) $value) > (int) $parameter) {
                            $failed = $label . ' maksimal ' . $parameter . ' karakter.';
                        }
                        break;
                    case 'numeric':
                        if (!$isEmpty && !is_numeric($value)) {
                            $failed = $label . ' harus berupa angka.';
                        }
                        break;
                    case 'integer':
                        if (!$isEmpty && filter_var($value, FILTER_VALIDATE_INT) === false) {
                            $failed = $label . ' harus berupa angka bulat.';
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', (string) $parameter);
                        if (!$isEmpty && !in_array((string) $value, $allowed, true)) {
                            $failed = $label . ' tidak valid.';
                        }
                        break;
                    case 'date':
                        if (!$isEmpty && strtotime((string) $value) === false) {
                            $failed = $label . ' harus berupa tanggal yang valid.';
                        }
                        break;
                    case 'after':
                        if (!$isEmpty && !empty($data[$parameter]) && strtotime((string) $value) < strtotime((string) $data[$parameter])) {
                            $failed = $label . ' tidak boleh sebelum ' . ($labels[$parameter] ?? $parameter) . '.';
                        }
                        break;
                    case 'confirmed':
                        if (($data[$field . '_confirmation'] ?? null) !== $value) {
                            $failed = 'Konfirmasi ' . strtolower($label) . ' tidak cocok.';
                        }
                        break;
                    case 'password':
                        if (!$isEmpty && mb_strlen((string) $value) < 8) {
                            $failed = 'Kata sandi minimal 8 karakter.';
                        }
                        break;
                }

                if ($failed !== null) {
                    $errors[$field] = $failed;
                    break;
                }
            }
        }

        return $errors;
    }
}
