<table class="items-table">
    <thead>
        <tr>
            <th class="col-sku">SKU</th>
            <th class="col-product">Product</th>
            <th class="col-unit">Unit</th>
            <th class="col-qty">Qty In</th>
            <th class="col-qty">Qty Out</th>
            <th class="col-qty">Net Change</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stock_movements as $item)
            <tr>
                <td class="col-sku">{{ $item->product->sku }}</td>
                <td class="col-product">{{ $item->product->name }}</td>
                <td class="col-unit">{{ $item->product->unit->code }}</td>
                <td class="col-qty">{{ '+' . number_format($item->qty_in, 3) }}</td>
                <td class="col-qty">{{ number_format($item->qty_out, 3) }}</td>
                <td class="col-qty">{{ ($item->qty_in + $item->qty_out > 0 ? '+' : '') . number_format($item->qty_in + $item->qty_out, 3) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>