SELECT
    cantidad_documentos,
    total_2025,
    total_m3,
    promedio_mensual_total,
    promedio_mensual_m3,
    ROUND(total_2025 / cantidad_documentos, 0)  AS promedio_por_documento_total,
    ROUND(total_m3 / cantidad_documentos, 2)    AS promedio_por_documento_m3
FROM (
    SELECT
        SUM(cantidad_documentos)                      AS cantidad_documentos,
        ROUND(SUM(total_2025), 0)                     AS total_2025,
        ROUND(SUM(total_m3), 2)                       AS total_m3,
        ROUND(AVG(total_2025), 0)                     AS promedio_mensual_total,
        ROUND(AVG(total_m3), 2)                       AS promedio_mensual_m3
    FROM (
        /* ====== NIVEL MES ====== */
        SELECT
            DATE_FORMAT(x.fecha, '%Y-%m')              AS mes,
            COUNT(*)                                   AS cantidad_documentos,
            SUM(x.total_documento)                     AS total_2025,
            SUM(x.total_m3) - COUNT(*)                 AS total_m3
        FROM (
            /* ====== NIVEL DOCUMENTO ====== */
            SELECT
                d.id,
                d.fecha,
                SUM(dt.neto)                           AS total_documento,
                SUM(dt.cantidad)                       AS total_m3
            FROM documents d
            LEFT JOIN details dt ON d.id = dt.document_id
            WHERE d.estado_documento = 'VIGENTE' and d.typedocument_id = 12
            AND d.fecha >= '2025-01-01'
            AND d.fecha <  '2026-01-01'
            GROUP BY d.id, d.fecha
        ) x
        GROUP BY DATE_FORMAT(x.fecha, '%Y-%m')
    ) y
) z;