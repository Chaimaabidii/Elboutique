<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: center; }
        th { background-color: #eee; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2> Sales & Prediction Report</h2>
    <table>
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Nom</th>
                <th>Ventes réelles</th>
                <th>Ventes prédites</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($report as $item)
                <tr>
                    <td>{{ $item['product_id'] }}</td>
                    <td>{{ $item['product_name'] }}</td>
                    <td>{{ $item['total_sales'] }}</td>
                    <td>{{ $item['predicted_sales'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
</body>
</html>
