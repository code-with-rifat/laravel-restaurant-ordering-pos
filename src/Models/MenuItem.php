<?php
namespace App\Models;

class MenuItem {
    public function __construct(
        public int $id,
        public string $dishName,
        public string $courseCategory, // 'Appetizer', 'Main Course', 'Dessert'
        public float $price,
        public array $addonModifiers = [],
        public bool $isAvailable = true
    ) {}
}