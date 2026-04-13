const express = require('express');
const { print } = require('pdf-to-printer');
const path = require('path');
const fs = require('fs');

const app = express();
app.use(express.json());

const SUMATRA_PATH = 'C:\\Users\\Shrek\\AppData\\Local\\SumatraPDF\\SumatraPDF.exe';
const PRINTER_NAME = 'L3150 Series(Network)';

app.post('/print', async (req, res) => {
    try {
        const { file } = req.body;

        if (!file) {
            return res.status(400).json({ error: 'Archivo no especificado' });
        }

        if (!fs.existsSync(file)) {
            return res.status(404).json({ error: 'Archivo no encontrado' });
        }

        await print(file, {
            printer: PRINTER_NAME,
            silent: true,
            sumatraPdfPath: SUMATRA_PATH,
        });

        return res.json({ status: 'ok' });
    } catch (error) {
        console.error(error);
        return res.status(500).json({ error: 'Error al imprimir' });
    }
});

app.listen(3333, () => {
    console.log('🖨️ Servicio de impresión activo en http://localhost:3333');
});
