<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novo Pedido Criado</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .panel { background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 5px; padding: 20px; margin: 20px 0; }
        .header { text-align: center; margin-bottom: 30px; }
        .button { display: inline-block; padding: 12px 24px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        .product-image { max-width: 200px; height: auto; border-radius: 5px; margin: 10px 0; }
        .product-info { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Novo Pedido Criado - #{{ $order->id }}</h1>
        </div>

        <p>Olá <strong>{{ $customer->name }}</strong>,</p>

        <p>Seu pedido foi criado com sucesso! Aqui estão os detalhes do seu pedido:</p>

        <div class="panel">
            <strong>Detalhes do Pedido:</strong><br><br>
            
            @if($product->photo)
            <div class="product-info">
                <img src="{{ $product->photo }}" alt="{{ $product->name }}" class="product-image">
            </div>
            @endif
            
            <strong>ID do Pedido:</strong> {{ $order->id }}<br>
            <strong>Data do Pedido:</strong> {{ $order->created_at->format('d/m/Y H:i') }}<br>
            <strong>Produto:</strong> {{ $product->name }}<br>
            <strong>Preço:</strong> R$ {{ number_format($product->price, 2, ',', '.') }}
        </div>

        <div class="panel">
            <strong>Informações do Cliente:</strong><br><br>
            <strong>Nome:</strong> {{ $customer->name }}<br>
            <strong>Email:</strong> {{ $customer->email }}<br>
            @if($customer->phone)
            <strong>Telefone:</strong> {{ $customer->phone }}<br>
            @endif
        </div>

        <p>Obrigado por escolher nossa pastelaria!</p>

        <p>Em breve entraremos em contato para confirmar os detalhes da entrega.</p>

        <p>Atenciosamente,<br>
        {{ config('app.name') }}</p>
    </div>
</body>
</html>