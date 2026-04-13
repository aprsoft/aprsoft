SELECT CONCAT(
'INSERT INTO documents (',
'parent_id, Referencia, CodRef, acuses, fmaPago, TpoTranCompra, TpoTranVenta, ',
'CdgSIISucur, expense_id, supplier_id, RUTSolicita, customermeter_id, ',
'customer_id, meter_id, reading_id, agreement_id, documentstate_id, ',
'documentstatu_id, typedocument_id, typefolio_id, applicationstate_id, ',
'user_id, folio, estado_documento, condicion_documento, exento, neto, ',
'TasaIVA, iva, total, valor_pagar, monto_periodo, lecturaanterior, ',
'lecturaactual, mes_cobro, nota, fecha, fecha_traspaso, ',
'previoustypedocument_id, fecha_pago, numero_orden, centro_costo, ',
'caf_id, timbre, fecha_resolucion, numero_resolucion, created_at, updated_at',
') VALUES (',
d.id, ', ',
IFNULL(QUOTE(d.Referencia),'NULL'), ', ',
IFNULL(d.CodRef,'NULL'), ', ',
IFNULL(QUOTE(d.acuses),'NULL'), ', ',
d.fmaPago, ', ',
d.TpoTranCompra, ', ',
d.TpoTranVenta, ', ',
IFNULL(d.CdgSIISucur,'NULL'), ', ',
IFNULL(d.expense_id,'NULL'), ', ',
IFNULL(d.supplier_id,'NULL'), ', ',
IFNULL(QUOTE(d.RUTSolicita),'NULL'), ', ',
IFNULL(d.customermeter_id,'NULL'), ', ',
d.customer_id, ', ',
IFNULL(d.meter_id,'NULL'), ', ',
IFNULL(d.reading_id,'NULL'), ', ',
IFNULL(d.agreement_id,'NULL'), ', ',
d.documentstate_id, ', ',
d.documentstatu_id, ', ',
13, ', ',                      
d.typefolio_id, ', ',
d.applicationstate_id, ', ',
d.user_id, ', ',
'NULL, ',                      
QUOTE(d.estado_documento), ', ',
QUOTE(d.condicion_documento), ', ',
d.exento, ', ',
d.neto, ', ',
d.TasaIVA, ', ',
d.iva, ', ',
d.total, ', ',
d.valor_pagar, ', ',
d.monto_periodo, ', ',
d.lecturaanterior, ', ',
d.lecturaactual, ', ',
QUOTE(d.mes_cobro), ', ',
IFNULL(QUOTE(d.nota),'NULL'), ', ',
QUOTE(d.fecha), ', ',
'NULL, ',                      -- fecha_traspaso
d.typedocument_id, ', ',       -- previoustypedocument_id
'NULL, ',
IFNULL(QUOTE(d.numero_orden),'NULL'), ', ',
IFNULL(QUOTE(d.centro_costo),'NULL'), ', ',
'NULL, NULL, ',
IFNULL(QUOTE(d.fecha_resolucion),'NULL'), ', ',
IFNULL(d.numero_resolucion,'NULL'), ', ',
'NOW(), NOW()',
');'
) AS insert_document
FROM documents d
WHERE d.id = 59441;



******************************************************************************************
******************************************************************************************

INSERT INTO details (
    nroLinDet, document_id, service_id, stretche_id, detailstate_id,
    estado_detalle, cantidad, valor, neto, iva, total, detalle,
    user_id, created_at, updated_at
)
SELECT
    det.nroLinDet,
    @new_document_id         AS document_id,   -- 🔴 NUEVO DOCUMENTO
    det.service_id,
    det.stretche_id,
    det.detailstate_id,
    det.estado_detalle,
    det.cantidad,
    det.valor,
    det.neto,
    det.iva,
    det.total,
    det.detalle,
    det.user_id,
    NOW(),
    NOW()
FROM details det
WHERE det.document_id = 59441; -- 👈 MISMO DOCUMENTO ORIGEN

