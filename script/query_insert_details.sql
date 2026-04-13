SELECT 
  CONCAT(
    'INSERT INTO `details` (',
    '`id`, `nroLinDet`, `document_id`, `service_id`, `stretche_id`, ',
    '`detailstate_id`, `estado_detalle`, `cantidad`, `valor`, ',
    '`neto`, `iva`, `total`, `detalle`, `user_id`, ',
    '`created_at`, `updated_at`',
    ') VALUES (',
    id, ', ',
    IFNULL(nroLinDet,'NULL'), ', ',
    document_id, ', ',
    IFNULL(service_id,'NULL'), ', ',
    IFNULL(stretche_id,'NULL'), ', ',
    IFNULL(detailstate_id,'NULL'), ', ',
    QUOTE(estado_detalle), ', ',
    IFNULL(cantidad,'NULL'), ', ',
    IFNULL(valor,'NULL'), ', ',
    IFNULL(neto,'NULL'), ', ',
    IFNULL(iva,'NULL'), ', ',
    IFNULL(total,'NULL'), ', ',
    IFNULL(QUOTE(detalle),'NULL'), ', ',
    IFNULL(user_id,'NULL'), ', ',
    IFNULL(QUOTE(created_at),'NULL'), ', ',
    IFNULL(QUOTE(updated_at),'NULL'),
    ');'
  ) AS sql_insert
FROM details
ORDER BY id DESC
LIMIT 500;
