<?php
// app/models/Validator.php

require_once __DIR__ . '/Database.php';

class Validator
{
    protected array $errors = [];
    protected string $currentField = '';
    protected $currentValue = null;
    protected array $data = [];
    protected ?mysqli $db = null;

    public function __construct(array $data = [])
    {
        $this->data = $data;

        // Coba koneksi ke database
        try {
            $this->db = Database::getInstance();
        } catch (Exception $e) {
            $this->db = null;
        }
    }

    /** 
     * Menentukan field yang sedang divalidasi 
     */
    public function field(string $name, $value): self
    {
        $this->currentField = $name;
        $this->currentValue = $value;
        return $this;
    }

    /** 
     * Set ulang semua data form (agar rule seperti confirmed() bisa bekerja)
     */
    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    /** 
     * Validasi wajib isi 
     */
    public function required(string $message = null): self
    {
        if ($this->isEmpty($this->currentValue)) {
            $this->addError($message ?? "{$this->currentField} wajib diisi.");
        }
        return $this;
    }

    /** 
     * numeric() - harus angka (int/float) 
     */
    public function numeric(string $message = null): self
    {
        if (!$this->isEmpty($this->currentValue) && !is_numeric($this->currentValue)) {
            $this->addError($message ?? "{$this->currentField} harus berupa angka.");
        }
        return $this;
    }

    /** 
     * between($min, $max) - nilai antara min dan max 
     */
    public function between($min, $max, string $message = null): self
    {
        if ($this->isEmpty($this->currentValue)) return $this;
        if (!is_numeric($this->currentValue)) {
            $this->addError($message ?? "{$this->currentField} harus berupa angka.");
            return $this;
        }

        $val = floatval($this->currentValue);
        if ($val < $min || $val > $max) {
            $this->addError($message ?? "{$this->currentField} harus antara {$min} dan {$max}.");
        }
        return $this;
    }

    /** 
     * in($array) - nilai harus dalam daftar array 
     */
    public function in(array $array, string $message = null): self
    {
        if ($this->isEmpty($this->currentValue)) return $this;
        if (!in_array($this->currentValue, $array, true)) {
            $this->addError($message ?? "{$this->currentField} tidak valid.");
        }
        return $this;
    }

    /** 
     * unique($table, $column, $exceptId = null) - harus unik di database 
     */
    public function unique(string $table, string $column, $exceptId = null, string $message = null): self
    {
        if ($this->isEmpty($this->currentValue) || !$this->db) return $this;

        // Sanitasi nama tabel & kolom agar aman
        if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) {
            $this->addError("Invalid table or column name for unique check");
            return $this;
        }

        if ($exceptId) {
            $sql = "SELECT COUNT(*) AS cnt FROM `{$table}` WHERE `{$column}` = ? AND id != ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("si", $this->currentValue, $exceptId);
        } else {
            $sql = "SELECT COUNT(*) AS cnt FROM `{$table}` WHERE `{$column}` = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("s", $this->currentValue);
        }

        if ($stmt && $stmt->execute()) {
            $res = $stmt->get_result()->fetch_assoc();
            if ($res && intval($res['cnt']) > 0) {
                $this->addError($message ?? "{$this->currentField} sudah digunakan.");
            }
        }
        return $this;
    }

    /** 
     * confirmed($field) - cocok dengan {field}_confirmation 
     */
    public function confirmed(string $field, string $message = null): self
    {
        $confirmKey = $field . '_confirmation';
        $confirmVal = $this->data[$confirmKey] ?? null;
        if ($this->currentValue !== $confirmVal) {
            $this->addError($message ?? "{$this->currentField} tidak sama dengan konfirmasi.");
        }
        return $this;
    }

    /** 
     * dateFormat($format) - validasi format tanggal 
     */
    public function dateFormat(string $format, string $message = null): self
    {
        if ($this->isEmpty($this->currentValue)) return $this;

        $d = DateTime::createFromFormat($format, $this->currentValue);
        $errors = DateTime::getLastErrors();
        if (!$d || $errors['warning_count'] > 0 || $errors['error_count'] > 0) {
            $this->addError($message ?? "{$this->currentField} harus berformat {$format}.");
        }
        return $this;
    }

    /** 
     * Helper internal 
     */
    protected function isEmpty($val): bool
    {
        return $val === null || $val === '' || (is_array($val) && count($val) === 0);
    }

    protected function addError(string $message): void
    {
        $this->errors[$this->currentField][] = $message;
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

    public function first(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }
}
