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
        <td>Print Date</td>
        <td>:</td>
        <td>{{ $print_date }}</td>
    </tr>
    @if ($start_date)
        <tr>
            <td>Start Date</td>
            <td>:</td>
            <td>{{ $start_date }}</td>
        </tr>
    @endif
    @if ($end_date)
        <tr>
            <td>End Date</td>
            <td>:</td>
            <td>{{ $end_date }}</td>
        </tr>
    @endif
</table>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Date</th>
            <th>Quantity on hand</th>
            <th>Quantity reserved</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($snapshots as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->snapshot_date }}</td>
                <td>{{ number_format($item->quantity_on_hand, 3) }}</td>
                <td>{{ number_format($item->quantity_reserved, 3) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>