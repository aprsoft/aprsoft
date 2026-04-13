SELECT 
  CONCAT(
    'INSERT INTO `documents` (',
    '`id`, `parent_id`, `Referencia`, `CodRef`, `acuses`, `fmaPago`, ',
    '`TpoTranCompra`, `TpoTranVenta`, `CdgSIISucur`, `expense_id`, ',
    '`supplier_id`, `RUTSolicita`, `customermeter_id`, `customer_id`, ',
    '`meter_id`, `reading_id`, `agreement_id`, `documentstate_id`, ',
    '`documentstatu_id`, `typedocument_id`, `typefolio_id`, ',
    '`applicationstate_id`, `user_id`, `folio`, `estado_documento`, ',
    '`condicion_documento`, `exento`, `neto`, `TasaIVA`, `iva`, `total`, ',
    '`valor_pagar`, `monto_periodo`, `lecturaanterior`, `lecturaactual`, ',
    '`mes_cobro`, `nota`, `fecha`, `fecha_traspaso`, ',
    '`previoustypedocument_id`, `fecha_pago`, `numero_orden`, ',
    '`centro_costo`, `created_at`, `updated_at`, `caf_id`, ',
    '`fecha_resolucion`, `numero_resolucion`',
    ') VALUES (',
    id, ', ',
    IFNULL(parent_id,'NULL'), ', ',
    IFNULL(QUOTE(Referencia),'NULL'), ', ',
    IFNULL(CodRef,'NULL'), ', ',
    IFNULL(QUOTE(acuses),'NULL'), ', ',
    IFNULL(QUOTE(fmaPago),'NULL'), ', ',
    IFNULL(TpoTranCompra,'NULL'), ', ',
    IFNULL(TpoTranVenta,'NULL'), ', ',
    IFNULL(CdgSIISucur,'NULL'), ', ',
    IFNULL(expense_id,'NULL'), ', ',
    IFNULL(supplier_id,'NULL'), ', ',
    IFNULL(QUOTE(RUTSolicita),'NULL'), ', ',
    IFNULL(customermeter_id,'NULL'), ', ',
    IFNULL(customer_id,'NULL'), ', ',
    IFNULL(meter_id,'NULL'), ', ',
    IFNULL(reading_id,'NULL'), ', ',
    IFNULL(agreement_id,'NULL'), ', ',
    IFNULL(documentstate_id,'NULL'), ', ',
    IFNULL(documentstatu_id,'NULL'), ', ',
    IFNULL(typedocument_id,'NULL'), ', ',
    IFNULL(typefolio_id,'NULL'), ', ',
    IFNULL(applicationstate_id,'NULL'), ', ',
    IFNULL(user_id,'NULL'), ', ',
    IFNULL(folio,'NULL'), ', ',
    QUOTE(estado_documento), ', ',
    IFNULL(QUOTE(condicion_documento),'NULL'), ', ',
    IFNULL(exento,'NULL'), ', ',
    IFNULL(neto,'NULL'), ', ',
    IFNULL(TasaIVA,'NULL'), ', ',
    IFNULL(iva,'NULL'), ', ',
    IFNULL(total,'NULL'), ', ',
    IFNULL(valor_pagar,'NULL'), ', ',
    IFNULL(monto_periodo,'NULL'), ', ',
    IFNULL(lecturaanterior,'NULL'), ', ',
    IFNULL(lecturaactual,'NULL'), ', ',
    IFNULL(QUOTE(mes_cobro),'NULL'), ', ',
    IFNULL(QUOTE(nota),'NULL'), ', ',
    IFNULL(QUOTE(fecha),'NULL'), ', ',
    IFNULL(QUOTE(fecha_traspaso),'NULL'), ', ',
    IFNULL(previoustypedocument_id,'NULL'), ', ',
    IFNULL(QUOTE(fecha_pago),'NULL'), ', ',
    IFNULL(QUOTE(numero_orden),'NULL'), ', ',
    IFNULL(QUOTE(centro_costo),'NULL'), ', ',
    IFNULL(QUOTE(created_at),'NULL'), ', ',
    IFNULL(QUOTE(updated_at),'NULL'), ', ',
    IFNULL(caf_id,'NULL'), ', ',    
    IFNULL(QUOTE(fecha_resolucion),'NULL'), ', ',
    IFNULL(numero_resolucion,'NULL'),
    ');'
  ) AS sql_insert
FROM documents
WHERE documents.reading_id is not null
ORDER BY id DESC
LIMIT 500;





SELECT 
  CONCAT(
    'INSERT INTO `details` (',
    '`id`, `nroLinDet`, `document_id`, `service_id`, `stretche_id`, ',
    '`detailstate_id`, `estado_detalle`, `cantidad`, `valor`, ',
    '`neto`, `iva`, `total`, `detalle`, `user_id`, ',
    '`created_at`, `updated_at`',
    ') VALUES (',
    d.id, ', ',
    IFNULL(d.nroLinDet,'NULL'), ', ',
    d.document_id, ', ',
    IFNULL(d.service_id,'NULL'), ', ',
    IFNULL(d.stretche_id,'NULL'), ', ',
    IFNULL(d.detailstate_id,'NULL'), ', ',
    QUOTE(d.estado_detalle), ', ',
    IFNULL(d.cantidad,'NULL'), ', ',
    IFNULL(d.valor,'NULL'), ', ',
    IFNULL(d.neto,'NULL'), ', ',
    IFNULL(d.iva,'NULL'), ', ',
    IFNULL(d.total,'NULL'), ', ',
    IFNULL(QUOTE(d.detalle),'NULL'), ', ',
    IFNULL(d.user_id,'NULL'), ', ',
    IFNULL(QUOTE(d.created_at),'NULL'), ', ',
    IFNULL(QUOTE(d.updated_at),'NULL'),
    ');'
  ) AS sql_insert
FROM details d
JOIN (
    SELECT id
    FROM documents
    WHERE reading_id = 59189
    ORDER BY id DESC
    LIMIT 1
) doc ON doc.id = d.document_id
ORDER BY d.document_id, d.id;

