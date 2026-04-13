<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Factura</title>

<style>
    body {
        background: #f5f7fa;
        font-family: Arial, Helvetica, sans-serif;
        margin: 0;
        padding: 0;
    }

    .email-container {
        max-width: 600px;
        margin: 30px auto;
        background: #ffffff;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 0 10px rgba(0,0,0,0.08);
    }

    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 10px;
    }

    .subtitle {
        text-align: center;
        color: #777;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .section-title {
        font-weight: bold;
        color: #333;
        margin-top: 20px;
        margin-bottom: 10px;
        font-size: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table th {
        background: #efefef;
        padding: 10px;
        text-align: left;
        font-size: 13px;
        border-bottom: 1px solid #ddd;
    }

    table td {
        padding: 10px;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }

    .summary {
        background: #f4f4f4;
        padding: 15px;
        margin-top: 20px;
        border-radius: 6px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .summary-item.total {
        font-weight: bold;
        font-size: 16px;
        margin-top: 10px;
    }

    .message-box {
        margin-top: 25px;
        padding: 15px;
        background: #fef8e7;
        border-left: 4px solid #f1c24b;
        border-radius: 5px;
        color: #6d5f23;
        font-size: 14px;
    }

    .btn {
        display: inline-block;
        background: #2563eb;
        color: #fff;
        padding: 12px 20px;
        border-radius: 6px;
        text-decoration: none;
        text-align: center;
        font-size: 14px;
        margin-top: 25px;
    }

    .footer {
        text-align: center;
        color: #888;
        font-size: 12px;
        margin-top: 35px;
        margin-bottom: 10px;
    }
</style>
</head>

<body>

<div class="email-container">

    <h1>Factura Nº F-2025-00152</h1>
    <p class="subtitle">Emitida el 07/12/2025 para Juan Pérez</p>

    <div class="section-title">Detalle de Items</div>

    <table>
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Servicio de Mantención</td>
                <td>1</td>
                <td>$45.000</td>
                <td>$45.000</td>
            </tr>
            <tr>
                <td>Cambio de Piezas</td>
                <td>2</td>
                <td>$15.000</td>
                <td>$30.000</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Resumen</div>

    <div class="summary">
        <div class="summary-item">
            <span>Subtotal:</span>
            <span>$75.000</span>
        </div>
        <div class="summary-item">
            <span>IVA (19%):</span>
            <span>$14.250</span>
        </div>
        <div class="summary-item total">
            <span>Total:</span>
            <span>$89.250</span>
        </div>
    </div>

    <div class="message-box">
        Gracias por preferir nuestros servicios. Si tienes dudas, responde este correo.
    </div>

    <div style="text-align:center;">
        <a href="#" class="btn">Descargar Factura en PDF</a>
    </div>

    <p class="footer">
        © 2025 APRSOFT — Todos los derechos reservados.
    </p>

</div>

</body>
</html>
