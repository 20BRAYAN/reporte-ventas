<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte - Ventas por Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Reporte de Ventas por Producto</h1>


        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Referencia</th>
                    <th class="text-end">Cantidad</th>
                    <th class="text-end">Total (COP)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($report as $row)
                <tr>
                    <td>{{ $row->producto }}</td>
                    <td>{{ $row->referencia }}</td>
                    <td class="text-end">{{ number_format($row->cantidad) }}</td>
                    <td class="text-end">{{ number_format($row->total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total General</th>
                    <th class="text-end">{{ number_format($totalGeneral, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>


    </div>
</body>

</html>