<table>
    <tr>
        <td>Product SKU</td>
        <td>:</td>
        <td>{{ $product->sku }}</td>
    </tr>
    <tr>
        <td>Product Name</td>
        <td>:</td>
        <td>{{ $product->name }}</td>
    </tr>
    <tr>
        <td>Print Date</td>
        <td>:</td>
        <td>{{ $print_date }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>Warehouse</th>
            <th>Date</th>
            <th>Quantity on hand</th>
            <th>Quantity reserved</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($snapshots as $item)
            <tr>
                <td>{{ $item->warehouse->name }}</td>
                <td>{{ $item->snapshot_date }}</td>
                <td>{{ number_format($item->quantity_on_hand, 3) }}</td>
                <td>{{ number_format($item->quantity_reserved, 3) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>