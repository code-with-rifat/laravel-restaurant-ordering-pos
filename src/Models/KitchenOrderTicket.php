<?php
namespace App\Models;

class KitchenOrderTicket {
    public function __construct(
        public int $ticketNumber,
        public int $tableNumber,
        public array $orderedDishes,
        public string $specialNotes = '',
        public string $orderTime = '',
        public string $kitchenStatus = 'cooking'
    ) {}
}