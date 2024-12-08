<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    @php
        $orderData = $mailData['orderData'];
    @endphp
    <table style="width: 100%; max-width: 600px; margin: 0 auto; border-collapse: collapse; border: 1px solid #ddd;">
        <tr>
            <td style="padding: 20px; background: #f4f4f4; text-align: center;">
                <h1 style="margin: 0; font-size: 24px; color: #333;">Invoice</h1>
                <p style="margin: 5px 0; font-size: 14px;">ID: {{ $mailData['data']['invoice_id'] ?? null }}</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 20px;">
                <h2 style="margin: 0 0 10px;"></h2>
                <p style="margin: 5px 0; font-size: 14px;">
                    To: <strong>{{ $orderData['shipping_fname'] }} {{ $orderData['shipping_lname'] }}</strong><br>
                    {{ $orderData['shipping_address'] }}<br>
                    {{ $orderData['shipping_city'] ?? null }}, {{ $orderData['shipping_country'] ?? null }}<br>
                    Phone: <strong>{{ $orderData['shipping_phone' ?? null] }}</strong>
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding: 10px 20px; background: #f4f4f4; font-size: 14px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #333; color: #fff;">
                            <th style="padding: 10px; text-align: left;">#</th>
                            <th style="padding: 10px; text-align: left;">Product</th>
                            <th style="padding: 10px; text-align: left;">Color</th>
                            <th style="padding: 10px; text-align: left;">Qty</th>
                            <th style="padding: 10px; text-align: left;">Price</th>
                            <th style="padding: 10px; text-align: left;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orderData['order_details'] as $item)
                            <tr>
                                <td style="padding: 10px;">{{ $loop->iteration }}</td>
                                <td style="padding: 10px;">{{ $item['product_name'] }}</td>
                                <td style="padding: 10px;">{{ $item['product_color_name'] }}</td>
                                <td style="padding: 10px;">{{ $item['quantity'] }}</td>
                                <td style="padding: 10px;">{{ $item['line_price'] }}</td>
                                <td style="padding: 10px;">{{ $item['total_price'] }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 20px; text-align: right;">
                <p style="margin: 5px 0;">SubTotal: <strong>{{ $orderData['total_price'] }}</strong></p>
                {{-- <p style="margin: 5px 0;">Tax (10%): <strong>$225</strong></p> --}}
                <p style="margin: 5px 0;">Shipping Fee: <strong>{{ $orderData['shipping_cost'] ?? 0 }}</strong></p>
                <p style="margin: 5px 0;">Total Amount: <strong>{{ $orderData['grand_total_price'] }}</strong></p>
                <br>
                <p style="margin: 5px 0;">Payment Status: <strong>{!! $orderData['payment_method'] == 'cod'
                    ? '<span style="color:red">Due</span>'
                    : '<span style="color:green">Paid</span>' !!}</strong></p>
            </td>
        </tr>
        <tr>
            <td style="padding: 20px; text-align: center; background: #f4f4f4;">
                <p style="margin: 5px 0;">{{ $mailData['title'] }}</p>

            </td>
        </tr>
    </table>
</body>

</html>
