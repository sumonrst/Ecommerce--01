<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

{{-- <div class="no-print">
    <button onclick="window.print()">🖨️ Print This Invoice</button>
</div> --}}

<table class="table" style="width: 100%; border-collapse: collapse;">
  <thead>
    <tr>
      <th scope="col">SI No</th>
      <th scope="col">Product Name</th>
      <th scope="col">Image</th>
      <th scope="col">Qty</th>
      <th scope="col">Price</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($orders as $key =>$order)
    <tr>
      <th style="border: 1px solid #e4e4e4" scope="row">{{ $key + 1 }}</th>
      <td style="border: 1px solid #e4e4e4">{{ $order->product_name }}</td>
      <td style="border: 1px solid #e4e4e4">
        <img src="{{ public_path($order->featured_image) }}"
     style="width: 80px; height: 50px; margin: 0 auto; display: block;" alt="">
      </td>
      <td style="border: 1px solid #e4e4e4">{{ $order->quantity }}</td>
      <td style="border: 1px solid #e4e4e4">{{ $order->price }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
</body>
</html>
