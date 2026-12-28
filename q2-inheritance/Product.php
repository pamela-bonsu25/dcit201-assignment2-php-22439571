<?php
class Product {
    public function __construct(protected string $name, protected float $price, private string $sku) {}
    final public function getSku(): string { return $this->sku; }
    public function getPrice(): float { return $this->price; }
    public function applyDiscount(float $percent): void {
        if ($percent < 0.0 || $percent > 100.0) throw new InvalidArgumentException('Discount percent must be between 0 and 100.');
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
    public function getSummary(): string {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }
}

