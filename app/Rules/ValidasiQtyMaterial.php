<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidasiQtyMaterial implements ValidationRule
{
    protected string $satuan;

    public function __construct(?string $satuan)
    {
        $this->satuan = strtoupper(trim($satuan ?? ''));
    }

    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {

        $satuanDesimal = [
            'KG',
            'TON',
            'M3',
            'LITER'
        ];

        if (!is_numeric($value) || $value < 0) {
            $fail("Nilai {$attribute} harus berupa angka positif.");
            return;
        }

        if (!in_array($this->satuan, $satuanDesimal)) {
            if (floor((float) $value) != (float) $value) {
                $fail(
                    "Satuan {$this->satuan} hanya boleh menggunakan bilangan bulat."
                );
            }
        }
    }
}
