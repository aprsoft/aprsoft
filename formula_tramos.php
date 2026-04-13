<?php

protected static function calcularTramos(int $consumo): array
{
    $result = [];

    $stretches = Stretche::where('estado_tramo', 'VIGENTE')
        ->orderBy('inicio')
        ->get();

    foreach ($stretches as $tramo) {

        // Si el consumo no alcanza este tramo
        if ($consumo < $tramo->inicio) {
            break;
        }

        // Límite real a cobrar en este tramo
        $limiteSuperior = min($consumo, $tramo->termino);

        $metrosEnTramo = $limiteSuperior - $tramo->inicio + 1;

        if ($metrosEnTramo > 0) {
            $result[] = [
                'tramo_id' => $tramo->id,
                'inicio'   => $tramo->inicio,
                'termino'  => $limiteSuperior,
                'metros'   => $metrosEnTramo,
                'valor'    => $tramo->valor,
                'total'    => $metrosEnTramo * $tramo->valor,
            ];
        }
    }

    return $result;
}
