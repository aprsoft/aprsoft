<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Información del Usuario</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 20px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        td {
            padding: 8px;
            border: 1px solid #ccc;
        }
        td:first-child {
            font-weight: bold;
            width: 30%;
            background: #f0f0f0;
        }
    </style>
</head>
<body>

    <h2>Información del Usuario</h2>

    <table>
        <tr>
            <td>RUT</td>
            <td>{{ $data->role }}</td>
        </tr>
        <tr>
            <td>Nombre</td>
            <td>{{ $data->name }}</td>
        </tr>
        <tr>
            <td>Apellido Paterno</td>
            <td>{{ $data->first_surname }}</td>
        </tr>
        <tr>
            <td>Apellido Materno</td>
            <td>{{ $data->second_surname }}</td>
        </tr>
        <tr>
            <td>Email</td>
            <td>{{ $data->email }}</td>
        </tr>
    </table>

</body>
</html>
