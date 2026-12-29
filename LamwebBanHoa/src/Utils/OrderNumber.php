<?php
// Lumina Floral Boutique - Order Number Generator

namespace Lumina\Utils;

class OrderNumber {
    public static function generate(): string {
        $dateStr = date('Ymd');
        $randomSuffix = str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        return "LUM-{$dateStr}-{$randomSuffix}";
    }
}
