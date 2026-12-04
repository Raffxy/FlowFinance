<?php

/**
 * FlowFinance Helper - Validator
 */

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data, array $rules): static
    {
        $validator = new static($data);
        $validator->validate($rules);
        return $validator;
    }

    private function validate(array $rules): void
    {
        foreach ($rules as $field => $ruleStr) {
            $value    = $this->data[$field] ?? null;
            $ruleList = explode('|', $ruleStr);

            foreach ($ruleList as $rule) {
                [$ruleName, $param] = array_pad(explode(':', $rule, 2), 2, null);

                match ($ruleName) {
                    'required' => $this->checkRequired($field, $value),
                    'email'    => $this->checkEmail($field, $value),
                    'min'      => $this->checkMin($field, $value, (int) $param),
                    'max'      => $this->checkMax($field, $value, (int) $param),
                    'numeric'  => $this->checkNumeric($field, $value),
                    'min_val'  => $this->checkMinVal($field, $value, (float) $param),
                    'date'     => $this->checkDate($field, $value),
                    'in'       => $this->checkIn($field, $value, explode(',', $param)),
                    'confirmed' => $this->checkConfirmed($field, $value),
                    default    => null,
                };
            }
        }
    }

    private function checkRequired(string $field, mixed $value): void
    {
        if ($value === null || $value === '') {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' wajib diisi.';
        }
    }

    private function checkEmail(string $field, mixed $value): void
    {
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'Format email tidak valid.';
        }
    }

    private function checkMin(string $field, mixed $value, int $min): void
    {
        if ($value && mb_strlen($value) < $min) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " minimal {$min} karakter.";
        }
    }

    private function checkMax(string $field, mixed $value, int $max): void
    {
        if ($value && mb_strlen($value) > $max) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " maksimal {$max} karakter.";
        }
    }

    private function checkNumeric(string $field, mixed $value): void
    {
        if ($value !== null && $value !== '' && !is_numeric($value)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' harus berupa angka.';
        }
    }

    private function checkMinVal(string $field, mixed $value, float $min): void
    {
        if (is_numeric($value) && (float) $value < $min) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " minimal {$min}.";
        }
    }

    private function checkDate(string $field, mixed $value): void
    {
        if ($value && !strtotime($value)) {
            $this->errors[$field][] = 'Format tanggal tidak valid.';
        }
    }

    private function checkIn(string $field, mixed $value, array $options): void
    {
        if ($value && !in_array($value, $options)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' tidak valid.';
        }
    }

    private function checkConfirmed(string $field, mixed $value): void
    {
        $confirmKey = $field . '_confirmation';
        if ($value !== ($this->data[$confirmKey] ?? null)) {
            $this->errors[$field][] = 'Konfirmasi ' . str_replace('_', ' ', $field) . ' tidak cocok.';
        }
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        foreach ($this->errors as $messages) {
            return $messages[0];
        }
        return '';
    }
}
