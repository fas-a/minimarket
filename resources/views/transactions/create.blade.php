@extends('adminlte::page')

@section('title', 'Create Transaction')

@section('content_header')
<h1>Create Transaction</h1>
@stop

@section('plugins.Select2', true)
@section('plugins.Sweetalert2', true)

@php
    $config = [
        "title" => "Select multiple Products...",
        "liveSearch" => true,
        "liveSearchPlaceholder" => "Search...",
        "showTick" => true,
        "actionsBox" => true,
    ];
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Create Transaction</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('transactions.store') }}" method="post">
            @csrf
            @method('POST')
            <x-adminlte-select-bs id="product" name="product[]" label="Product" :config="$config" multiple>
                @foreach ($products as $product)
                    <option value="{{ $product->product_id }}" {{ old('product') == $product->product_id ? 'selected' : '' }} data-price="{{ $product->price }}" data-max="{{ $product->stock }}">
                        {{ $product->product_code }} - {{ $product->product_name }}
                        </option>
                @endforeach
            </x-adminlte-select-bs>
            <div id="list-product" class="d-none">
                <h5>Selected Products</h5>
                <ul id="product-list" class="list-group list-group-flush">

                </ul>
            </div>
            <strong id="total">Total Payment : </strong>
            <x-adminlte-select name="payment_method" label="Payment Method" required>
                <option value="" disabled selected>Select Payment Method</option>
                <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="Credit Card" {{ old('payment_method') == 'Credit Card' ? 'selected' : '' }}>Credit Card
                </option>
                <option value="Debit Card" {{ old('payment_method') == 'Debit Card' ? 'selected' : '' }}>Debit Card
                </option>
            </x-adminlte-select>
            <x-adminlte-input name="nominal_payment" label="Nominal Payment" placeholder="ex. 12000" type="number"
                value="{{ old('nominal_payment') }}">
                <x-slot name="appendSlot">
                    <div class="input-group-text bg-dark">
                        <i class="fas fa-hashtag"></i>
                    </div>
                </x-slot>
            </x-adminlte-input>
            <div class="d-flex justify-content-end">
                <x-adminlte-button class="btn-flat confirm-submit" type="submit" label="Submit" theme="success"
                    icon="fas fa-lg fa-save" />
            </div>
        </form>
    </div>

</div>
@stop

@section('css')
@stop

@section('js')
@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productSelect = document.getElementById('product');
        const productList = document.getElementById('product-list');
        const listProductDiv = document.getElementById('list-product');
        const totalElement = document.getElementById('total');
        let totalPayment = 0; 

        productSelect.addEventListener('change', function () {
            const selectedOptions = Array.from(productSelect.selectedOptions);
            productList.innerHTML = '';
            totalPayment = 0;

            if (selectedOptions.length > 0) {
                listProductDiv.classList.remove('d-none');
                selectedOptions.forEach(option => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    const productCode = option.textContent.split(' - ')[0];
                    const productName = option.textContent.split(' - ')[1];
                    const productPrice = parseInt(option.dataset.price || 0);
                    const productStock = parseInt(option.dataset.max || 0);

                    li.textContent = `${productCode} - ${productName} (Price: ${productPrice}) (Stock: ${productStock})`;

                    const quantityInput = document.createElement('input');
                    quantityInput.setAttribute('type', 'number');
                    quantityInput.setAttribute('name', 'quantity[]');
                    quantityInput.setAttribute('placeholder', 'Quantity');
                    quantityInput.setAttribute('class', 'form-control mt-2');
                    quantityInput.setAttribute('required', true);
                    quantityInput.setAttribute('min', '1');
                    quantityInput.setAttribute('value', '1'); 
                    quantityInput.setAttribute('max', parseInt(option.dataset.max || 0));

                    quantityInput.addEventListener('input', function () {
                        const quantity = parseInt(this.value || 0);
                        const currentTotal = Array.from(productList.children).reduce((sum, item) => {
                            const price = parseInt(item.dataset.price || 0);
                            const qty = parseInt(item.querySelector('input[name="quantity[]"]').value || 0);
                            return sum + (price * qty);
                        }, 0);
                        totalPayment = currentTotal;
                        totalElement.textContent = `Total Payment : ${totalPayment}`;
                    });

                    const productPriceInput = document.createElement('input');
                    productPriceInput.setAttribute('type', 'hidden');
                    productPriceInput.setAttribute('name', 'product_price[]');
                    productPriceInput.setAttribute('value', productPrice);

                    const productCodeInput = document.createElement('input');
                    productCodeInput.setAttribute('type', 'hidden');
                    productCodeInput.setAttribute('name', 'product_code[]');
                    productCodeInput.setAttribute('value', productCode);

                    const productNameInput = document.createElement('input');
                    productNameInput.setAttribute('type', 'hidden');
                    productNameInput.setAttribute('name', 'product_name[]');
                    productNameInput.setAttribute('value', productName);

                    li.dataset.price = productPrice; 
                    li.appendChild(quantityInput);
                    li.appendChild(productPriceInput);
                    li.appendChild(productCodeInput);
                    li.appendChild(productNameInput);

                    productList.appendChild(li);

                    totalPayment += productPrice;
                });

                totalElement.textContent = `Total Payment : ${totalPayment}`;
            } else {
                listProductDiv.classList.add('d-none');
                totalElement.textContent = `Total Payment : 0`;
            }
        });
    });
</script>
@stop
@stop