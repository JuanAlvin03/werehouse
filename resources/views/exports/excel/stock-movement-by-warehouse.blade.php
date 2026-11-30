<table>
    <tr>
        <td>Warehouse</td>
        <td>:</td>
        <td>{{ $warehouse->name }}</td>
    </tr>
    <tr>
        <td>Address</td>
        <td>:</td>
        <td>{{ $warehouse->address }}</td>
    </tr>
    <tr>
        <td>Date</td>
        <td>:</td>
        <td>{{ $start_date }} - {{ $end_date }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>SKU</th>
            <th>Product</th>
            <th>Unit</th>
            <th>Qty In</th>
            <th>Qty Out</th>
            <th>Net Change</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stock_movements as $item)
            <tr>
                <td>{{ $item->product->sku }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->product->unit->code }}</td>
                <td>{{ number_format($item->qty_in, 3) }}</td>
                <td>{{ number_format($item->qty_out, 3) }}</td>
                <td>{{ number_format($item->qty_in + $item->qty_out, 3) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>