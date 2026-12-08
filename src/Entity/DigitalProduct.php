<?php 
declare (strict_types=1);

namespace App\Entity;

class DigitalProduct extends AbstractProduct{
    protected string $downloadUrl;

    public function __construct(string $sku, string $name, int $price, string $downloadUrl) {
        parent::__construct($sku, $name, $price);
        $this->downloadUrl = $downloadUrl;
    }

    public function calculateShippingCost(int $qty): int
    {
        return 0;
    }

    public function fullFill(int $qty): string
    {
        $licenseCode = strtoupper(bin2hex(random_bytes(16)));

        return "License: {$licenseCode} | Download: {$this->downloadUrl}";
    }

    public function getDownloadUrl(): string {
        return $this->downloadUrl;
    }

}

?>