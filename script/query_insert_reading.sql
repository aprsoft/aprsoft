SELECT 
  CONCAT(
    'INSERT INTO `readings` (',
    '`id`, `meter_id`, `readingstate_id`, `readingstatu_id`, ',
    '`estado_lectura`, `condicion_lectura`, `validate`, ',
    '`user_id`, `lectura`, `mes_cobro`, `average`, ',
    '`fecha`, `created_at`, `updated_at`',
    ') VALUES (',
    r.id, ', ',
    r.meter_id, ', ',
    IFNULL(r.readingstate_id,'NULL'), ', ',
    IFNULL(r.readingstatu_id,'NULL'), ', ',
    QUOTE(r.estado_lectura), ', ',
    QUOTE(r.condicion_lectura), ', ',
    IFNULL(QUOTE(r.`validate`),'NULL'), ', ',
    IFNULL(r.user_id,'NULL'), ', ',
    r.lectura, ', ',
    IFNULL(QUOTE(r.mes_cobro),'NULL'), ', ',
    IFNULL(r.average,'NULL'), ', ',
    IFNULL(QUOTE(r.fecha),'NULL'), ', ',
    IFNULL(QUOTE(r.created_at),'NULL'), ', ',
    IFNULL(QUOTE(r.updated_at),'NULL'),
    ');'
  ) AS sql_insert
FROM readings r
WHERE r.id IN (
    SELECT DISTINCT reading_id
    FROM documents d
    WHERE reading_id IS NOT NULL
    ORDER BY d.id DESC
    LIMIT 50;
)

