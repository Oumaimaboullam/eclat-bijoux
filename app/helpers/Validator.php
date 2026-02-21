<?php

class Validator {
    private array $errors = [];

    public function required(string $field, string $value, string $label = ''): self {
        if (trim($value) === '') {
            $this->errors[$field] = ($label ?: $field) . ' est obligatoire.';
        }
        return $this;
    }

    public function email(string $field, string $value): self {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = 'Adresse e-mail invalide.';
        }
        return $this;
    }

    public function minLength(string $field, string $value, int $min, string $label = ''): self {
        if (mb_strlen(trim($value)) < $min) {
            $this->errors[$field] = ($label ?: $field) . " doit contenir au moins {$min} caractères.";
        }
        return $this;
    }

    public function match(string $field, string $value1, string $value2, string $label = ''): self {
        if ($value1 !== $value2) {
            $this->errors[$field] = ($label ?: 'Les champs') . ' ne correspondent pas.';
        }
        return $this;
    }

    public function numeric(string $field, string $value, string $label = ''): self {
        if (!is_numeric($value)) {
            $this->errors[$field] = ($label ?: $field) . ' doit être un nombre.';
        }
        return $this;
    }

    public function positive(string $field, string $value, string $label = ''): self {
        if (!is_numeric($value) || (float)$value <= 0) {
            $this->errors[$field] = ($label ?: $field) . ' doit être un nombre positif.';
        }
        return $this;
    }

    public function hasErrors(): bool {
        return !empty($this->errors);
    }

    public function getErrors(): array {
        return $this->errors;
    }

    public function firstError(): ?string {
        return !empty($this->errors) ? reset($this->errors) : null;
    }
}
