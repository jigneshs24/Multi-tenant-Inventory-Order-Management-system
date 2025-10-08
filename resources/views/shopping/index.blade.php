@extends('template.layout')
@section('title', 'Products')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Product Cards -->
        <div class="row" id="productCardsContainer">
            <div class="col-md-4 mb-4" id="loading">
                <div class="card">
                    <div class="card-body text-center">
                        <p class="text-muted">Loading products...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart Section (initially hidden) -->
        <div class="row mt-5" id="cartSection" style="display: none;">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">🛒 Cart</h5>
                    </div>
                    <div class="card-body" id="cartContainer">
                        <p class="text-muted text-center">Cart is loading...</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('ajax-script')
    <script>
        $(document).ready(function () {

            // Load all products
            function loadProducts() {
                $.ajax({
                    url: "{{ route('api-product-index') }}",
                    type: "GET",
                    success: function (response) {
                        let html = '';
                        if (response.data && response.data.length) {
                            $('#loading').hide();
                            response.data.forEach(element => {
                                html += `
                                            <div class="col-md-4 mb-4">
                                                <div class="card shadow-sm">
                                                    <img src="${element.image_url || '{{ asset('assets/img/product.png') }}'}"
                                                         class="card-img-top"
                                                         alt="${element.name}"
                                                         onerror="this.onerror=null;this.src='{{ asset('assets/img/product.png') }}';">
                                                    <div class="card-body">
                                                        <h5 class="card-title">${element.name}</h5>
                                                        <p class="card-text">${element.description || 'No description available'}</p>
                                                        <p class="fw-bold">Price: $${element.price}</p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(${element.id}, 'decrease')">-</button>
                                                                <span id="qty-${element.id}" class="mx-3">1</span>
                                                                <button class="btn btn-outline-secondary btn-sm" onclick="updateQuantity(${element.id}, 'increase')">+</button>
                                                            </div>
                                                            <button class="btn btn-primary btn-sm" onclick="addToCart(${element.id})">Add to Cart</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>`;
                            });
                        } else {
                            html = `<div class="col-12 text-center text-muted">No data found</div>`;
                        }
                        $('#productCardsContainer').html(html);
                    },
                    error: function () {
                        $('#productCardsContainer').html(`<div class="col-12 text-center text-danger">Failed to load products</div>`);
                    }
                });
            }

            // Add to Cart
            window.addToCart = function (productId) {
                const qty = parseInt($(`#qty-${productId}`).text());
                $.ajax({
                    url: '/api/cart/add',
                    type: 'POST',
                    data: {
                        product_id: productId,
                        quantity: qty,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        loadCart();
                    },
                    error: function (response) {
                        toastr.error(response.responseJSON.message || "Something went wrong!");
                    }
                });
            }

            // Quantity changer (on product cards)
            window.updateQuantity = function (productId, action) {
                let qtyElement = $(`#qty-${productId}`);
                let qty = parseInt(qtyElement.text());
                if (action === 'increase') qty++;
                if (action === 'decrease' && qty > 1) qty--;
                qtyElement.text(qty);
            }

            // Load Cart
            function loadCart() {
                $.ajax({
                    url: '/api/cart',
                    type: 'GET',
                    success: function (response) {
                        const cart = response.data;
                        let html = '';
                        let total = 0;

                        if (cart.items && cart.items.length) {
                            $('#cartSection').show(); // Show cart section

                            html += `<div class="table-responsive"><table class="table table-bordered align-middle">
                                                <thead><tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Qty</th>
                                                    <th>Total</th>
                                                    <th>Action</th>
                                                </tr></thead><tbody>`;

                            cart.items.forEach(item => {
                                const product = item.product;
                                const subtotal = product.price * item.quantity;
                                total += subtotal;

                                html += `<tr>
                                            <td>${product.name}</td>
                                            <td>$${product.price}</td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-secondary" onclick="updateCartItem(${product.id}, ${item.quantity - 1})" ${item.quantity <= 1 ? 'disabled' : ''}>-</button>
                                                <span class="mx-2">${item.quantity}</span>
                                                <button class="btn btn-sm btn-outline-secondary" onclick="updateCartItem(${product.id}, ${item.quantity + 1})">+</button>
                                            </td>
                                            <td>$${subtotal.toFixed(2)}</td>
                                            <td>
                                                <button class="btn btn-sm btn-danger" onclick="removeCartItem(${product.id})">Remove</button>
                                            </td>
                                        </tr>`;
                            });

                            html += `</tbody></table></div>
                                             <div class="d-flex justify-content-between align-items-center mt-3">
                                                 <div class="fw-bold fs-5">Total: $${total.toFixed(2)}</div>
                                                 <button class="btn btn-success" onclick="placeOrder()">Place Order</button>
                                             </div>`;
                        } else {
                            $('#cartSection').hide(); // Hide cart section when empty
                        }

                        $('#cartContainer').html(html);
                    },
                    error: function () {
                        $('#cartContainer').html(`<p class="text-danger text-center">Failed to load cart.</p>`);
                    }
                });
            }

            // Update Cart Item Quantity
            window.updateCartItem = function (productId, newQty) {
                if (newQty < 1) return;

                $.ajax({
                    url: '/api/cart/update',
                    type: 'POST',
                    data: {
                        product_id: productId,
                        quantity: newQty,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        loadCart();
                    },
                    error: function (xhr) {
                        toastr.error(xhr.responseJSON.message || 'Failed to update cart item.');
                    }
                });
            }

            // Remove from Cart
            window.removeCartItem = function (productId) {
                if (!confirm('Remove this item from cart?')) return;

                $.ajax({
                    url: '/api/cart/remove',
                    type: 'POST',
                    data: {
                        product_id: productId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        loadCart();
                    },
                    error: function (xhr) {
                        toastr.error(xhr.responseJSON.message || 'Failed to remove item.');
                    }
                });
            }

            // Place Order
            window.placeOrder = function () {
                if (!confirm('Are you sure you want to place this order?')) return;

                $.ajax({
                    url: '/api/order/create',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        loadCart();
                    },
                    error: function (xhr) {
                        toastr.error(xhr.responseJSON.message || 'Failed to place order.');
                    }
                });
            }

            // Init
            loadProducts();
            loadCart();
        });
    </script>
@endsection