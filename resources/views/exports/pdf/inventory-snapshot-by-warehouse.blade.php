<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title }}</title>
    @include('exports.pdf.partials.css')
</head>
<body>
    <div class="report-container">
        {{-- Header --}}
        <div class="doc-header">
            <div class="doc-header-left">
                <h1 class="doc-type">Inventory Snapshot Report</h1>
            </div>
        </div>

        {{-- Document Metadata & Locations --}}
        <div class="meta-grid">
            <div class="meta-col">
                <h2 class="section-label">Document Details</h2>
                <table class="info-table">
                    <tr>
                        <td class="info-key">Print Date</td>
                        <td class="info-val">{{ $print_date }}</td>
                    </tr>
                    @if ($start_date)
                        <tr>
                            <td class="info-key">Start Date</td>
                            <td class="info-val">{{ $start_date }}</td>
                        </tr>
                    @endif
                    @if ($end_date)
                        <tr>
                            <td class="info-key">End Date</td>
                            <td class="info-val">{{ $end_date }}</td>
                        </tr>
                    @endif
                </table>
            </div>

            <div class="meta-col">
                <h2 class="section-label">Location</h2>
                <div class="location-block">
                    <div class="location-role">Warehouse</div>
                    <div class="location-name">{{ $warehouse->name }}</div>
                    <div class="location-address">{{ $warehouse->address }}</div>
                </div>
            </div>
        </div>

        {{-- Line Items --}}
        <h2 class="section-label">Inventory Snapshots</h2>
        <table class="items-table">
            <thead>
                <tr>
                    <th class="col-sku">Product</th>
                    <th class="col-product">Date</th>
                    <th class="col-qty">Quantity on hand</th>
                    <th class="col-qty">Quantity Reserved</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($snapshots as $item)
                    <tr>
                        <td class="col-sku">{{ $item->product->name }}</td>
                        <td class="col-product">{{ $item->snapshot_date }}</td>
                        <td class="col-qty">{{ number_format($item->quantity_on_hand, 3) }}</td>
                        <td class="col-qty">{{ number_format($item->quantity_reserved, 3) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>