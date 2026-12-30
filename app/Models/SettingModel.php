<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table         = 'settings';
    protected $allowedFields = ['name', 'value'];

    private static ?array $all = null;

    public static function all(): array
    {
        return self::$all ??= array_column(model(self::class)->findAll(), 'value', 'name');
    }

    public function put(array $values): void
    {
        $this->db->transStart();

        foreach ($values as $name => $value) {
            $row = $this->where('name', $name)->first();
            $row ? $this->update($row['id'], ['value' => $value]) : $this->insert(['name' => $name, 'value' => $value]);
        }
        $this->db->transComplete();
        self::$all = null;
    }
}
