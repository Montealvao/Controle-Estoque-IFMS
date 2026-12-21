<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Confirmação de Venda</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.5; max-width: 640px; margin: 0 auto; padding: 20px;">
  <h2 style="color: #9c5a2c; margin-bottom: 4px;">Estoque IFMS</h2>
  <p style="margin-top: 0; color: #666;">Confirmação da sua venda</p>

  <p>Olá, <strong>{{ $venda->cliente->nome }}</strong>!</p>
  <p>Sua compra/venda foi registrada com sucesso. Confira os detalhes abaixo:</p>

  <table style="width: 100%; border-collapse: collapse; margin: 16px 0;">
    <tr>
      <td style="padding: 6px; border: 1px solid #ddd;"><strong>Documento</strong></td>
      <td style="padding: 6px; border: 1px solid #ddd;">{{ $venda->documento }}</td>
    </tr>
    <tr>
      <td style="padding: 6px; border: 1px solid #ddd;"><strong>Data</strong></td>
      <td style="padding: 6px; border: 1px solid #ddd;">{{ $venda->data->format('d/m/Y') }}</td>
    </tr>
    <tr>
      <td style="padding: 6px; border: 1px solid #ddd;"><strong>Forma de pagamento</strong></td>
      <td style="padding: 6px; border: 1px solid #ddd;">{{ $venda->formaPagamento->descricao ?? '—' }}</td>
    </tr>
    <tr>
      <td style="padding: 6px; border: 1px solid #ddd;"><strong>Valor total</strong></td>
      <td style="padding: 6px; border: 1px solid #ddd;"><strong>R$ {{ number_format($venda->valor, 2, ',', '.') }}</strong></td>
    </tr>
  </table>

  <h3 style="margin-bottom: 8px;">Itens</h3>
  <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
    <thead>
      <tr style="background: #f5efe8;">
        <th style="text-align: left; padding: 6px; border: 1px solid #ddd;">Produto</th>
        <th style="text-align: right; padding: 6px; border: 1px solid #ddd;">Qtd</th>
        <th style="text-align: right; padding: 6px; border: 1px solid #ddd;">Unitário</th>
        <th style="text-align: right; padding: 6px; border: 1px solid #ddd;">Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($venda->itens as $item)
        <tr>
          <td style="padding: 6px; border: 1px solid #ddd;">{{ $item->produto->nome }}</td>
          <td style="text-align: right; padding: 6px; border: 1px solid #ddd;">{{ $item->quantidade }}</td>
          <td style="text-align: right; padding: 6px; border: 1px solid #ddd;">R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
          <td style="text-align: right; padding: 6px; border: 1px solid #ddd;">R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <p style="color: #777; font-size: 12px;">Este é um e-mail automático enviado pelo sistema Estoque IFMS.</p>
</body>
</html>
