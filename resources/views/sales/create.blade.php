<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold mb-1">New Sale</h2>
            <p class="text-muted mb-0">Create invoice and reduce product stock.</p>
        </div>
    </x-slot>

    <x-page-card>
        <x-slot name="title">Sale Invoice Form</x-slot>

        @if ($errors->any())
            <div class="alert alert-danger">
                @error('stock')
                    {{ $message }}
                @else
                    Please check all required fields.
                @enderror
            </div>
        @endif

        <form method="POST" action="{{ route('sales.store') }}">
            @csrf

            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Invoice No</label>
                    <input type="text" name="invoice_no" class="form-control" value="{{ 'SALE-' . time() }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Walk-in Customer">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Customer Phone</label>
                    <input type="text" name="customer_phone" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sale Date</label>
                    <input type="date" name="sale_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Sale Items</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="saleTable">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th width="150">Quantity</th>
                            <th width="180">Unit Price</th>
                            <th width="180">Subtotal</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select name="product_id[]" class="form-select product-select" required>
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                                data-price="{{ $product->selling_price }}"
                                                data-stock="{{ $product->quantity }}">
                                            {{ $product->name }} (Stock: {{ $product->quantity }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted stock-info"></small>
                            </td>

                            <td>
                                <input type="number" name="quantity[]" class="form-control quantity" value="1" min="1" required>
                            </td>

                            <td>
                                <input type="number" name="unit_price[]" class="form-control unit-price" value="0" min="0" step="0.01" required>
                            </td>

                            <td>
                                <input type="text" class="form-control subtotal" value="0" readonly>
                            </td>

                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                    Remove
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="button" id="addRow" class="btn btn-outline-primary mb-3">
                + Add Product Row
            </button>

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>

                <div class="col-md-6 text-end">
                    <h4 class="fw-bold">
                        Grand Total: Rs. <span id="grandTotal">0.00</span>
                    </h4>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-success">
                    Save Sale
                </button>

                <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </div>
        </form>
    </x-page-card>

    <script>
        function calculateTotals() {
            let grandTotal = 0;

            document.querySelectorAll('#saleTable tbody tr').forEach(row => {
                let qty = parseFloat(row.querySelector('.quantity').value) || 0;
                let price = parseFloat(row.querySelector('.unit-price').value) || 0;
                let subtotal = qty * price;

                row.querySelector('.subtotal').value = subtotal.toFixed(2);
                grandTotal += subtotal;
            });

            document.getElementById('grandTotal').innerText = grandTotal.toFixed(2);
        }

        document.getElementById('addRow').addEventListener('click', function () {
            let tableBody = document.querySelector('#saleTable tbody');
            let firstRow = tableBody.querySelector('tr');
            let newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input').forEach(input => {
                if (input.classList.contains('quantity')) input.value = 1;
                else input.value = 0;
            });

            newRow.querySelector('select').selectedIndex = 0;
            newRow.querySelector('.stock-info').innerText = '';
            tableBody.appendChild(newRow);
            calculateTotals();
        });

        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('product-select')) {
                let selected = e.target.options[e.target.selectedIndex];
                let price = selected.getAttribute('data-price') || 0;
                let stock = selected.getAttribute('data-stock') || 0;
                let row = e.target.closest('tr');

                row.querySelector('.unit-price').value = price;
                row.querySelector('.stock-info').innerText = 'Available Stock: ' + stock;
                row.querySelector('.quantity').setAttribute('max', stock);

                calculateTotals();
            }
        });

        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('quantity') || e.target.classList.contains('unit-price')) {
                calculateTotals();
            }
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-row')) {
                let rows = document.querySelectorAll('#saleTable tbody tr');

                if (rows.length > 1) {
                    e.target.closest('tr').remove();
                    calculateTotals();
                }
            }
        });

        calculateTotals();
    </script>
</x-app-layout>