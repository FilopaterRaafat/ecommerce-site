<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Welcome {{ $order->customer_name }}</h1>
    <p>Price : {{ $order->total }}</p>
</body>

</html>