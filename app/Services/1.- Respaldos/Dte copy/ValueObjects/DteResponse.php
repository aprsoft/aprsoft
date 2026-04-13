<?php
// app/Services/Dte/ValueObjects/DteResponse.php

namespace App\Services\Dte\ValueObjects;

class DteResponse
{
    public function __construct(
        public bool $accepted,
        public ?int $folio = null,        
        public ?string $message = null,
        public array $warnings = [],
        public array $errors = [],
        public array $raw = []
    ) {}
}
