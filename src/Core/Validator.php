<?php

namespace Core;

class Validator {
    private array $errors = [];

    public function validate(array $data, array $rules): bool {
        $this->errors = [];
        $db = Database::getInstance();

        foreach ($rules as $field => $fieldRules) {
            $value = trim($data[$field] ?? '');
            $fieldLabel = str_replace('_', ' ', ucfirst($field));

            foreach ($fieldRules as $rule) {
                if ($rule === 'required' && ($value === '' || $value === null)) {
                    $this->errors[$field][] = "Field {$fieldLabel} wajib diisi.";
                } elseif ($rule === 'email' && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "Format {$fieldLabel} tidak valid.";
                } elseif ($rule === 'numeric' && $value !== '' && !is_numeric($value)) {
                    $this->errors[$field][] = "Field {$fieldLabel} harus berupa angka.";
                } elseif (str_starts_with($rule, 'min:')) {
                    $minVal = (float) substr($rule, 4);
                    if ($value !== '' && is_numeric($value) && (float)$value < $minVal) {
                        $this->errors[$field][] = "Field {$fieldLabel} minimal bernilai {$minVal}.";
                    } elseif ($value !== '' && !is_numeric($value) && strlen($value) < $minVal) {
                        $this->errors[$field][] = "Field {$fieldLabel} minimal {$minVal} karakter.";
                    }
                } elseif (str_starts_with($rule, 'unique:')) {
                    // format: unique:table,column[,ignore_id,id_column]
                    $parts = explode(',', substr($rule, 7));
                    $table = $parts[0];
                    $column = $parts[1] ?? $field;
                    $ignoreId = $parts[2] ?? null;
                    $idCol = $parts[3] ?? 'id';

                    if ($value !== '') {
                        $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = :val";
                        $params = [':val' => $value];
                        if ($ignoreId !== null && $ignoreId !== '') {
                            $sql .= " AND {$idCol} != :ignore_id";
                            $params[':ignore_id'] = $ignoreId;
                        }
                        $stmt = $db->prepare($sql);
                        $stmt->execute($params);
                        if ($stmt->fetchColumn() > 0) {
                            $this->errors[$field][] = "{$fieldLabel} sudah digunakan.";
                        }
                    }
                } elseif (str_starts_with($rule, 'date_after_or_equal:')) {
                    $otherField = substr($rule, 20);
                    $otherValue = trim($data[$otherField] ?? '');
                    if ($value !== '' && $otherValue !== '') {
                        if (strtotime($value) < strtotime($otherValue)) {
                            $this->errors[$field][] = "Tanggal pengembalian tidak boleh sebelum tanggal mulai.";
                        }
                    }
                }
            }
        }

        return empty($this->errors);
    }

    public function getErrors(): array {
        return $this->errors;
    }

    public function getFirstErrors(): array {
        $firsts = [];
        foreach ($this->errors as $field => $errs) {
            $firsts[$field] = $errs[0] ?? '';
        }
        return $firsts;
    }
}
