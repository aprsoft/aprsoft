INSERT INTO readings (
    meter_id,
    readingstate_id,
    readingstatu_id,
    estado_lectura,
    condicion_lectura,
    `validate`,
    user_id,
    lectura,
    mes_cobro,
    average,
    fecha,
    created_at,
    updated_at
)
SELECT
    m.id,
    NULL,
    NULL,
    'VIGENTE',
    'EN PROCESO',
    'VALIDADA',
    NULL,
    0,
    'INICIO|MEDIDOR',
    NULL,
    NOW(),
    NOW(),
    NOW()
FROM meters m
LEFT JOIN readings r ON r.meter_id = m.id
WHERE r.id IS NULL;
