<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Document;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'name'            => $this->faker->name(),
            'email'           => 'r.rojas.ruiz@gmail.com',
            'rut'            => $this->generateRut(),
            'typedocument_id' => $this->faker->randomElement([12, 15, 16]),
            
        ];
    }

    // Genera un RUN/RUT concatenado (EJ: 123456789)

    private function generateRut(): string
    {
        $number = fake()->numberBetween(1000000, 25000000); // rango real RUT
        $dv = $this->computeDv($number);

        return $number . $dv; // sin puntos ni guion
    }

    /**
     * Calcula el dígito verificador
     */
    private function computeDv(int $number): string
    {
        $s = 1;
        $m = 0;

        for (; $number; $number = intdiv($number, 10)) {
            $s = ($s + ($number % 10) * (9 - $m++ % 6)) % 11;
        }

        return $s ? chr($s + 47) : 'K';
    }
}
