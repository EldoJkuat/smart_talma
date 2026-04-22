<?php $__env->startSection('content'); ?>
    <style>
        .sale-shell {
            display: grid;
            gap: 20px;
        }
        .sale-top {
            display: grid;
            gap: 20px;
            grid-template-columns: minmax(0, 1.35fr) minmax(320px, 0.85fr);
            align-items: start;
        }
        .sale-stack {
            display: grid;
            gap: 18px;
        }
        .steps {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .step-card {
            background: rgba(15, 118, 110, 0.07);
            border: 1px solid rgba(15, 118, 110, 0.08);
            border-radius: 18px;
            padding: 16px;
        }
        .step-card strong {
            display: block;
            margin-bottom: 6px;
            font-size: 1rem;
        }
        .step-card span {
            color: var(--muted);
            line-height: 1.55;
            font-size: 0.95rem;
        }
        .field-help {
            display: block;
            margin-top: 7px;
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.45;
            font-weight: 500;
        }
        .field-help.warn {
            color: var(--accent);
        }
        .sale-sidebar {
            position: sticky;
            top: 102px;
            display: grid;
            gap: 18px;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 9px 12px;
            background: rgba(15, 118, 110, 0.08);
            color: var(--brand);
            font-size: 0.92rem;
            font-weight: 800;
        }
        .summary-grid {
            display: grid;
            gap: 14px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            align-items: center;
            color: var(--muted);
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(18, 32, 47, 0.08);
        }
        .summary-row strong {
            color: var(--ink);
        }
        .summary-row.total {
            padding-top: 2px;
            font-size: 1.05rem;
        }
        .summary-row.total strong {
            font-size: 1.65rem;
            letter-spacing: -0.04em;
        }
        .quick-note {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(180, 83, 9, 0.08);
            color: #8a4607;
            line-height: 1.55;
            font-size: 0.92rem;
        }
        .product-stage {
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            box-shadow: 0 18px 46px rgba(18, 32, 47, 0.1);
            overflow: hidden;
        }
        .product-stage-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 22px;
            background: rgba(248, 251, 252, 0.94);
            border-bottom: 1px solid rgba(18, 32, 47, 0.08);
        }
        .toolbar-note {
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.55;
            margin-top: 8px;
            max-width: 64ch;
        }
        .product-stage-body {
            padding: 10px 22px 0;
        }
        .product-stage-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 18px 22px 22px;
            border-top: 1px solid rgba(18, 32, 47, 0.08);
            background: rgba(248, 251, 252, 0.84);
        }
        .product-stage-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .items-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
            background: transparent;
        }
        .items-table th,
        .items-table td {
            vertical-align: top;
        }
        .items-table thead th {
            color: var(--muted);
            font-weight: 800;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            background: rgba(15, 118, 110, 0.04);
        }
        .items-table select,
        .items-table input {
            margin-top: 0;
        }
        .product-cell {
            min-width: 320px;
        }
        .qty-cell {
            min-width: 110px;
        }
        .price-cell {
            min-width: 150px;
        }
        .total-cell {
            min-width: 140px;
        }
        .row-actions {
            width: 54px;
            text-align: right;
        }
        .line-total {
            font-weight: 800;
            white-space: nowrap;
        }
        .empty-line {
            color: var(--muted);
            font-style: italic;
        }
        .stock-chip {
            display: inline-flex;
            align-items: center;
            margin-top: 8px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.08);
            color: var(--brand);
            font-size: 0.8rem;
            font-weight: 800;
        }
        .icon-btn {
            border: 1px solid rgba(18, 32, 47, 0.08);
            border-radius: 999px;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--danger);
            box-shadow: none;
            font-weight: 800;
        }
        .icon-btn:hover,
        .icon-btn:focus-visible {
            transform: none;
            box-shadow: none;
            background: rgba(185, 28, 28, 0.08);
        }
        .quick-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 10px 0 18px;
        }
        .quick-actions button {
            box-shadow: none;
            padding: 10px 14px;
        }
        .checkout-bar {
            display: none;
        }
        .checkout-bar strong {
            font-size: 1.2rem;
            letter-spacing: -0.03em;
        }
        .payment-modal {
            position: fixed;
            inset: 0;
            z-index: 70;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(18, 32, 47, 0.55);
            backdrop-filter: blur(6px);
        }
        .payment-modal.is-open {
            display: flex;
        }
        .payment-dialog {
            width: min(100%, 560px);
            background: #fff;
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 24px 70px rgba(18, 32, 47, 0.25);
        }
        .payment-dialog .summary-grid {
            margin-top: 10px;
        }
        @media (max-width: 980px) {
            .sale-top {
                grid-template-columns: 1fr;
            }
            .sale-sidebar {
                position: static;
            }
        }
        @media (max-width: 860px) {
            .items-table,
            .items-table thead,
            .items-table tbody,
            .items-table tr,
            .items-table th,
            .items-table td {
                display: block;
            }
            .items-table thead {
                display: none;
            }
            .items-table tr {
                border: 1px solid rgba(18, 32, 47, 0.08);
                border-radius: 18px;
                padding: 14px;
                margin-bottom: 14px;
                background: #fff;
            }
            .items-table td {
                border-bottom: 0;
                padding: 0 0 12px;
            }
            .items-table td:last-child {
                padding-bottom: 0;
            }
            .items-table td::before {
                content: attr(data-label);
                display: block;
                margin-bottom: 6px;
                color: var(--muted);
                font-size: 0.78rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.08em;
            }
            .row-actions {
                width: 100%;
                text-align: left;
            }
            .product-cell,
            .qty-cell,
            .price-cell,
            .total-cell {
                min-width: 0;
            }
        }
        @media (max-width: 720px) {
            .steps {
                grid-template-columns: 1fr;
            }
            .product-stage-head,
            .product-stage-foot {
                flex-direction: column;
                align-items: stretch;
            }
            .checkout-bar {
                position: sticky;
                bottom: 12px;
                z-index: 12;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 14px 16px;
                border-radius: 18px;
                background: rgba(18, 32, 47, 0.94);
                color: white;
                box-shadow: 0 18px 36px rgba(18, 32, 47, 0.22);
            }
            .checkout-bar .btn {
                box-shadow: none;
            }
        }
    </style>

    <div class="hero">
        <p class="eyebrow">Point Of Sale</p>
        <h1>Create Sale</h1>
        <p class="muted">A simpler cashier workflow: choose products, confirm payment, and let the system show totals and balance instantly.</p>
    </div>

    <div class="steps">
        <div class="step-card">
            <strong>1. Select sale details</strong>
            <span>Pick the branch and customer before adding products.</span>
        </div>
        <div class="step-card">
            <strong>2. Add products</strong>
            <span>Search by SKU or product name, confirm quantity, and let price fill automatically.</span>
        </div>
        <div class="step-card">
            <strong>3. Confirm payment</strong>
            <span>Use the payment popup to choose method, amount, and reference before saving.</span>
        </div>
    </div>

    <form class="sale-shell" method="POST" action="<?php echo e(route('sales.store')); ?>" id="sale-form">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="payment_method" id="payment-method-hidden" value="<?php echo e(old('payment_method', 'cash')); ?>">
        <input type="hidden" name="paid_amount" id="paid-amount-hidden" value="<?php echo e(old('paid_amount', 0)); ?>">
        <input type="hidden" name="mpesa_flow" id="mpesa-flow-hidden" value="<?php echo e(old('mpesa_flow', 'stk')); ?>">
        <input type="hidden" name="mpesa_phone" id="mpesa-phone-hidden" value="<?php echo e(old('mpesa_phone')); ?>">
        <input type="hidden" name="requested_payment_amount" id="requested-payment-amount-hidden" value="<?php echo e(old('requested_payment_amount', 0)); ?>">

        <div class="sale-top">
            <div class="sale-stack">
                <div class="surface">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Sale Details</p>
                            <h2>Start The Transaction</h2>
                        </div>
                        <span class="status-pill" id="payment-status-pill">Awaiting items</span>
                    </div>

                    <div class="form-grid">
                        <label>
                            Branch
                            <select name="branch_id" required>
                                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($branch->id); ?>" <?php if(old('branch_id') == $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-help">Choose the branch whose stock should reduce after the sale.</span>
                        </label>
                        <label>
                            Customer
                            <select name="customer_id">
                                <option value="">Walk-in customer</option>
                                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($customer->id); ?>" <?php if(old('customer_id') == $customer->id): echo 'selected'; endif; ?>><?php echo e($customer->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <span class="field-help">Use a registered customer if this sale may go on credit or needs a statement later.</span>
                        </label>
                        <label>
                            Discount Amount
                            <input type="number" step="0.01" name="discount_amount" id="discount-amount" value="<?php echo e(old('discount_amount', 0)); ?>">
                            <span class="field-help">Optional. Use this when giving a negotiated reduction.</span>
                        </label>
                        <label>
                            Tax Amount
                            <input type="number" step="0.01" name="tax_amount" id="tax-amount" value="<?php echo e(old('tax_amount', 0)); ?>">
                            <span class="field-help">Optional. Add tax only where your pricing needs it.</span>
                        </label>
                    </div>

                    <label>
                        Payment Reference
                        <input type="text" name="reference" value="<?php echo e(old('reference')); ?>" placeholder="M-Pesa code, bank ref, cheque no.">
                        <span class="field-help">Useful for M-Pesa and bank reconciliation.</span>
                    </label>

                    <label>
                        Notes
                        <textarea name="notes" rows="3" placeholder="Add any delivery or sale notes here"><?php echo e(old('notes')); ?></textarea>
                    </label>
                </div>
            </div>

            <aside class="sale-sidebar">
                <div class="card">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Live Summary</p>
                            <h2>Order Total</h2>
                        </div>
                    </div>

                    <div class="summary-grid">
                        <div class="summary-row">
                            <span>Items in sale</span>
                            <strong id="summary-items">0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Lines used</span>
                            <strong id="summary-lines">0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong>KES <span id="summary-subtotal">0.00</span></strong>
                        </div>
                        <div class="summary-row">
                            <span>Discount</span>
                            <strong>KES <span id="summary-discount">0.00</span></strong>
                        </div>
                        <div class="summary-row">
                            <span>Tax</span>
                            <strong>KES <span id="summary-tax">0.00</span></strong>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <strong>KES <span id="summary-total">0.00</span></strong>
                        </div>
                        <div class="summary-row">
                            <span>Payment method</span>
                            <strong id="summary-method">Cash</strong>
                        </div>
                        <div class="summary-row">
                            <span>Paid</span>
                            <strong>KES <span id="summary-paid">0.00</span></strong>
                        </div>
                        <div class="summary-row">
                            <span>Balance</span>
                            <strong>KES <span id="summary-balance">0.00</span></strong>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="section-head">
                        <div>
                            <p class="eyebrow">Quick Guide</p>
                            <h2>Cashier Tips</h2>
                        </div>
                    </div>
                    <div class="quick-note">
                        Search by SKU or product name, press Enter to move quickly through quantity and price, then use the payment popup to finish the sale.
                    </div>
                </div>
            </aside>
        </div>

        <section class="product-stage">
            <div class="product-stage-head">
                <div>
                    <p class="eyebrow">Products</p>
                    <h2>Add Items</h2>
                    <p class="toolbar-note">Use the full-width workspace below to add products clearly, check available stock, and move fast with the keyboard.</p>
                </div>
            </div>

            <div class="product-stage-body">
                <table class="items-table">
                    <thead>
                    <tr>
                        <th style="width: 44%;">Product</th>
                        <th style="width: 14%;">Qty</th>
                        <th style="width: 18%;">Unit Price</th>
                        <th style="width: 16%;">Line Total</th>
                        <th class="row-actions" style="width: 8%;">Action</th>
                    </tr>
                    </thead>
                    <tbody id="sale-lines">
                    <?php
                        $oldItems = old('items', []);
                        $rowCount = max(5, count($oldItems));
                    ?>
                    <?php for($i = 0; $i < $rowCount; $i++): ?>
                        <?php
                            $selectedProduct = $products->firstWhere('id', (int) old("items.$i.product_id"));
                            $selectedLabel = $selectedProduct ? $selectedProduct->sku.' - '.$selectedProduct->name : '';
                        ?>
                        <tr class="sale-line" data-row-index="<?php echo e($i); ?>">
                            <td class="product-cell" data-label="Product">
                                <input type="text" class="product-search" list="product-catalog" value="<?php echo e($selectedLabel); ?>" placeholder="Type SKU or product name">
                                <input type="hidden" name="items[<?php echo e($i); ?>][product_id]" class="product-id" value="<?php echo e(old("items.$i.product_id")); ?>">
                                <span class="field-help product-help">Start typing SKU or product name, then choose the matching item.</span>
                                <span class="stock-chip product-stock" style="<?php echo e(old("items.$i.product_id") ? '' : 'display:none'); ?>">Stock: --</span>
                            </td>
                            <td class="qty-cell" data-label="Quantity">
                                <input type="number" name="items[<?php echo e($i); ?>][quantity]" class="line-qty" min="1" value="<?php echo e(old("items.$i.quantity", $i === 0 ? 1 : '')); ?>">
                            </td>
                            <td class="price-cell" data-label="Unit Price">
                                <input type="number" name="items[<?php echo e($i); ?>][price]" class="line-price" step="0.01" value="<?php echo e(old("items.$i.price", 0)); ?>">
                            </td>
                            <td class="total-cell" data-label="Line Total">
                                <div class="line-total">KES <span class="line-total-value">0.00</span></div>
                                <div class="empty-line">Auto</div>
                            </td>
                            <td class="row-actions" data-label="Action">
                                <button type="button" class="icon-btn remove-line" aria-label="Remove item row">Clear</button>
                            </td>
                        </tr>
                    <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <div class="product-stage-foot">
                <span class="meta-chip">Products ready for checkout</span>
                <div class="product-stage-meta">
                    <button type="button" class="btn-secondary" id="add-line">Add Item</button>
                    <button type="submit">Complete Sale</button>
                </div>
            </div>
        </section>
    </form>

    <datalist id="product-catalog">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($product->sku); ?> - <?php echo e($product->name); ?>"></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </datalist>

    <div class="checkout-bar">
        <div>
            <div class="muted" style="color: rgba(255,255,255,0.72);">Sale total</div>
            <strong>KES <span id="mobile-total">0.00</span></strong>
        </div>
        <button type="submit" form="sale-form" class="btn">Complete Sale</button>
    </div>

    <div class="payment-modal" id="payment-modal" aria-hidden="true">
        <div class="payment-dialog" role="dialog" aria-modal="true" aria-labelledby="payment-dialog-title">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Payment</p>
                    <h2 id="payment-dialog-title">Confirm Payment</h2>
                </div>
            </div>

            <div class="summary-grid" style="margin-bottom: 18px;">
                <div class="summary-row total">
                    <span>Sale total</span>
                    <strong>KES <span id="modal-total">0.00</span></strong>
                </div>
                <div class="summary-row">
                    <span>Current balance</span>
                    <strong>KES <span id="modal-balance">0.00</span></strong>
                </div>
            </div>

            <div class="quick-actions">
                <button type="button" class="btn-secondary payment-shortcut" data-method="cash" data-fill="total">Full Amount</button>
                <button type="button" class="btn-secondary payment-shortcut" data-method="cash">Cash</button>
                <button type="button" class="btn-secondary payment-shortcut" data-method="mpesa" data-flow="stk" data-fill="total">M-Pesa STK</button>
                <button type="button" class="btn-secondary payment-shortcut" data-method="mpesa" data-flow="till" data-fill="total">M-Pesa Till</button>
                <button type="button" class="btn-secondary payment-shortcut" data-method="credit" data-fill="zero">Credit</button>
            </div>

            <div class="form-grid">
                <label>
                    Payment Method
                    <select id="payment-method-modal">
                        <option value="cash">Cash</option>
                        <option value="mpesa">M-Pesa</option>
                        <option value="bank">Bank</option>
                        <option value="credit">Credit</option>
                    </select>
                    <span class="field-help">Choose how the customer is paying for this sale.</span>
                </label>
                <label>
                    Amount Received
                    <input type="number" step="0.01" id="paid-amount-modal" value="0">
                    <span class="field-help">Enter the amount paid now. Leave `0` for a full credit sale.</span>
                </label>
            </div>

            <div class="form-grid" id="mpesa-extra-fields" style="display:none;">
                <label>
                    M-Pesa Flow
                    <select id="mpesa-flow-modal">
                        <option value="stk">STK Push</option>
                        <option value="till">Till Verification</option>
                    </select>
                    <span class="field-help">Use STK Push to prompt the customer on phone, or Till verification after they pay manually.</span>
                </label>
                <label>
                    Customer Phone
                    <input type="text" id="mpesa-phone-modal" value="<?php echo e(old('mpesa_phone')); ?>" placeholder="07XXXXXXXX or 2547XXXXXXXX">
                    <span class="field-help">Required for STK Push. Optional for Till verification.</span>
                </label>
            </div>

            <label>
                Payment Reference
                <input type="text" id="reference-modal" value="<?php echo e(old('reference')); ?>" placeholder="M-Pesa code, bank ref, cheque no.">
                <span class="field-help">Optional, but useful for reconciliation.</span>
            </label>

            <div class="actions">
                <button type="button" class="btn-secondary" id="cancel-payment">Back</button>
                <button type="button" id="confirm-payment">Save Sale</button>
            </div>
        </div>
    </div>

    <template id="sale-line-template">
        <tr class="sale-line" data-row-index="__INDEX__">
            <td class="product-cell" data-label="Product">
                <input type="text" class="product-search" list="product-catalog" value="" placeholder="Type SKU or product name">
                <input type="hidden" name="items[__INDEX__][product_id]" class="product-id" value="">
                <span class="field-help product-help">Start typing SKU or product name, then choose the matching item.</span>
                <span class="stock-chip product-stock" style="display:none">Stock: --</span>
            </td>
            <td class="qty-cell" data-label="Quantity">
                <input type="number" name="items[__INDEX__][quantity]" class="line-qty" min="1" value="">
            </td>
            <td class="price-cell" data-label="Unit Price">
                <input type="number" name="items[__INDEX__][price]" class="line-price" step="0.01" value="0">
            </td>
            <td class="total-cell" data-label="Line Total">
                <div class="line-total">KES <span class="line-total-value">0.00</span></div>
                <div class="empty-line">Auto</div>
            </td>
            <td class="row-actions" data-label="Action">
                <button type="button" class="icon-btn remove-line" aria-label="Remove item row">Clear</button>
            </td>
        </tr>
    </template>

    <?php
        $productCatalogData = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'label' => $product->sku.' - '.$product->name,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) $product->selling_price,
                'stocks' => $product->stocks->mapWithKeys(function ($stock) {
                    return [$stock->branch_id => $stock->quantity];
                })->toArray(),
            ];
        })->values();
    ?>

    <script>
        (function () {
            const form = document.getElementById('sale-form');

            if (!form) {
                return;
            }

            const numberValue = (input) => {
                const value = parseFloat(input?.value || '0');
                return Number.isFinite(value) ? value : 0;
            };

            const formatMoney = (value) => value.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            const branchSelect = form.querySelector('select[name="branch_id"]');
            const customerSelect = form.querySelector('select[name="customer_id"]');
            const referenceField = form.querySelector('input[name="reference"]');
            const productCatalog = <?php echo json_encode($productCatalogData, 15, 512) ?>;
            const productMap = new Map(productCatalog.map((product) => [product.label.toLowerCase(), product]));
            const productIdMap = new Map(productCatalog.map((product) => [String(product.id), product]));

            const paymentStatusPill = document.getElementById('payment-status-pill');
            const discountInput = document.getElementById('discount-amount');
            const taxInput = document.getElementById('tax-amount');
            const paidInput = document.getElementById('paid-amount-hidden');
            const paymentMethod = document.getElementById('payment-method-hidden');
            const mpesaFlowHidden = document.getElementById('mpesa-flow-hidden');
            const mpesaPhoneHidden = document.getElementById('mpesa-phone-hidden');
            const requestedPaymentAmountHidden = document.getElementById('requested-payment-amount-hidden');
            const saleLines = document.getElementById('sale-lines');
            const addLineButton = document.getElementById('add-line');
            const lineTemplate = document.getElementById('sale-line-template');

            const summaryItems = document.getElementById('summary-items');
            const summaryLines = document.getElementById('summary-lines');
            const summarySubtotal = document.getElementById('summary-subtotal');
            const summaryDiscount = document.getElementById('summary-discount');
            const summaryTax = document.getElementById('summary-tax');
            const summaryTotal = document.getElementById('summary-total');
            const summaryPaid = document.getElementById('summary-paid');
            const summaryBalance = document.getElementById('summary-balance');
            const summaryMethod = document.getElementById('summary-method');
            const mobileTotal = document.getElementById('mobile-total');

            const paymentModal = document.getElementById('payment-modal');
            const paymentMethodModal = document.getElementById('payment-method-modal');
            const paidAmountModal = document.getElementById('paid-amount-modal');
            const mpesaExtraFields = document.getElementById('mpesa-extra-fields');
            const mpesaFlowModal = document.getElementById('mpesa-flow-modal');
            const mpesaPhoneModal = document.getElementById('mpesa-phone-modal');
            const referenceModal = document.getElementById('reference-modal');
            const modalTotal = document.getElementById('modal-total');
            const modalBalance = document.getElementById('modal-balance');
            const cancelPaymentButton = document.getElementById('cancel-payment');
            const confirmPaymentButton = document.getElementById('confirm-payment');

            let nextIndex = Array.from(form.querySelectorAll('.sale-line')).length;

            const getProductByText = (text) => productMap.get(String(text || '').trim().toLowerCase()) || null;
            const getProductById = (id) => productIdMap.get(String(id || '')) || null;
            const getBranchStock = (product) => {
                if (!product) {
                    return null;
                }
                const branchId = branchSelect?.value;
                return branchId && product.stocks && product.stocks[branchId] !== undefined
                    ? product.stocks[branchId]
                    : null;
            };

            const syncLine = (row) => {
                const searchInput = row.querySelector('.product-search');
                const productIdInput = row.querySelector('.product-id');
                const qtyInput = row.querySelector('.line-qty');
                const priceInput = row.querySelector('.line-price');
                const totalValue = row.querySelector('.line-total-value');
                const stockChip = row.querySelector('.product-stock');
                const helpText = row.querySelector('.product-help');

                const product = getProductById(productIdInput.value) || getProductByText(searchInput.value);

                if (product) {
                    productIdInput.value = product.id;
                    searchInput.value = product.label;
                    if (!numberValue(priceInput) || priceInput.dataset.autofilled !== 'manual') {
                        priceInput.value = Number(product.price).toFixed(2);
                    }
                    const stock = getBranchStock(product);
                    stockChip.style.display = 'inline-flex';
                    stockChip.textContent = stock === null ? 'Stock: --' : `Stock: ${stock}`;
                    helpText.textContent = `${product.sku} selected. Press Enter to move quickly through the row.`;
                    helpText.classList.remove('warn');
                } else {
                    productIdInput.value = '';
                    stockChip.style.display = 'none';
                    helpText.textContent = searchInput.value
                        ? 'Choose a product from the suggestions so pricing and stock tracking stay correct.'
                        : 'Start typing SKU or product name, then choose the matching item.';
                    helpText.classList.toggle('warn', Boolean(searchInput.value));
                }

                const lineTotal = numberValue(qtyInput) * numberValue(priceInput);
                totalValue.textContent = formatMoney(lineTotal);

                return {
                    hasItem: Boolean(productIdInput.value),
                    quantity: numberValue(qtyInput),
                    lineTotal,
                };
            };

            const refreshSummary = () => {
                const rows = Array.from(form.querySelectorAll('.sale-line'));
                let subtotal = 0;
                let itemCount = 0;
                let lineCount = 0;

                rows.forEach((row) => {
                    const state = syncLine(row);
                    if (state.hasItem) {
                        subtotal += state.lineTotal;
                        itemCount += state.quantity || 0;
                        lineCount += 1;
                    }
                });

                const discount = numberValue(discountInput);
                const tax = numberValue(taxInput);
                const paid = numberValue(paidInput);
                const total = Math.max(0, subtotal - discount + tax);
                const balance = Math.max(0, total - paid);
                const selectedMethod = paymentMethod.value || 'cash';

                summaryItems.textContent = itemCount;
                summaryLines.textContent = lineCount;
                summarySubtotal.textContent = formatMoney(subtotal);
                summaryDiscount.textContent = formatMoney(discount);
                summaryTax.textContent = formatMoney(tax);
                summaryTotal.textContent = formatMoney(total);
                mobileTotal.textContent = formatMoney(total);
                summaryMethod.textContent = selectedMethod.charAt(0).toUpperCase() + selectedMethod.slice(1);
                summaryPaid.textContent = formatMoney(paid);
                summaryBalance.textContent = formatMoney(balance);

                let status = 'Awaiting items';
                if (subtotal > 0) {
                    if (paid <= 0 || selectedMethod === 'credit') {
                        status = balance > 0 ? 'Credit sale pending' : 'Ready to save';
                    } else if (paid >= total) {
                        status = 'Fully paid';
                    } else {
                        status = 'Part payment';
                    }
                }

                paymentStatusPill.textContent = status;
            };

            const bindRow = (row) => {
                const searchInput = row.querySelector('.product-search');
                const productIdInput = row.querySelector('.product-id');
                const qtyInput = row.querySelector('.line-qty');
                const priceInput = row.querySelector('.line-price');
                const removeButton = row.querySelector('.remove-line');

                const commitProduct = () => {
                    const product = getProductByText(searchInput.value);
                    productIdInput.value = product ? product.id : '';
                    priceInput.dataset.autofilled = '';
                    if (product && !qtyInput.value) {
                        qtyInput.value = 1;
                    }
                    refreshSummary();
                };

                searchInput.addEventListener('input', commitProduct);
                searchInput.addEventListener('change', commitProduct);
                searchInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        commitProduct();
                        qtyInput.focus();
                        qtyInput.select();
                    }
                });

                qtyInput.addEventListener('input', refreshSummary);
                qtyInput.addEventListener('change', refreshSummary);
                qtyInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        priceInput.focus();
                        priceInput.select();
                    }
                });

                priceInput.addEventListener('input', () => {
                    priceInput.dataset.autofilled = 'manual';
                    refreshSummary();
                });
                priceInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        const rows = Array.from(saleLines.querySelectorAll('.sale-line'));
                        const nextRow = rows[rows.indexOf(row) + 1];
                        if (nextRow) {
                            nextRow.querySelector('.product-search')?.focus();
                        } else {
                            addLineButton.click();
                        }
                    }
                });

                removeButton.addEventListener('click', () => {
                    const rows = Array.from(saleLines.querySelectorAll('.sale-line'));

                    if (rows.length === 1) {
                        searchInput.value = '';
                        productIdInput.value = '';
                        qtyInput.value = '';
                        priceInput.value = '0';
                        priceInput.dataset.autofilled = '';
                    } else {
                        row.remove();
                    }

                    refreshSummary();
                });
            };

            const openPaymentModal = () => {
                modalTotal.textContent = summaryTotal.textContent;
                modalBalance.textContent = summaryBalance.textContent;
                paymentMethodModal.value = paymentMethod.value || 'cash';
                paidAmountModal.value = requestedPaymentAmountHidden.value || paidInput.value || 0;
                mpesaFlowModal.value = mpesaFlowHidden.value || 'stk';
                mpesaPhoneModal.value = mpesaPhoneHidden.value || '';
                referenceModal.value = referenceField.value || '';
                toggleMpesaFields();
                paymentModal.classList.add('is-open');
                paymentModal.setAttribute('aria-hidden', 'false');
                paymentMethodModal.focus();
            };

            const closePaymentModal = () => {
                paymentModal.classList.remove('is-open');
                paymentModal.setAttribute('aria-hidden', 'true');
            };

            Array.from(form.querySelectorAll('.sale-line')).forEach(bindRow);

            [discountInput, taxInput, paidInput, paymentMethod, branchSelect].forEach((input) => {
                input.addEventListener('input', refreshSummary);
                input.addEventListener('change', refreshSummary);
            });

            addLineButton.addEventListener('click', () => {
                const markup = lineTemplate.innerHTML.replaceAll('__INDEX__', nextIndex);
                saleLines.insertAdjacentHTML('beforeend', markup);
                const newRow = saleLines.lastElementChild;
                bindRow(newRow);
                nextIndex += 1;
                newRow.querySelector('.product-search')?.focus();
                refreshSummary();
            });

            paymentMethodModal.addEventListener('change', () => {
                if (paymentMethodModal.value === 'credit') {
                    paidAmountModal.value = '0';
                }
                if (paymentMethodModal.value === 'mpesa' && !paidAmountModal.value) {
                    paidAmountModal.value = summaryTotal.textContent.replace(/,/g, '');
                }
                toggleMpesaFields();
            });

            document.querySelectorAll('.payment-shortcut').forEach((button) => {
                button.addEventListener('click', () => {
                    paymentMethodModal.value = button.dataset.method;
                    if (button.dataset.flow) {
                        mpesaFlowModal.value = button.dataset.flow;
                    }
                    const total = parseFloat(summaryTotal.textContent.replace(/,/g, '')) || 0;
                    if (button.dataset.fill === 'total') {
                        paidAmountModal.value = total.toFixed(2);
                    }
                    if (button.dataset.fill === 'zero' || button.dataset.method === 'credit') {
                        paidAmountModal.value = '0';
                    }
                    if (!button.dataset.fill && button.dataset.method !== 'credit') {
                        paidAmountModal.focus();
                        paidAmountModal.select();
                    }
                    toggleMpesaFields();
                });
            });

            const toggleMpesaFields = () => {
                const isMpesa = paymentMethodModal.value === 'mpesa';
                mpesaExtraFields.style.display = isMpesa ? 'grid' : 'none';
            };

            cancelPaymentButton.addEventListener('click', closePaymentModal);
            paymentModal.addEventListener('click', (event) => {
                if (event.target === paymentModal) {
                    closePaymentModal();
                }
            });

            confirmPaymentButton.addEventListener('click', () => {
                const total = parseFloat(summaryTotal.textContent.replace(/,/g, '')) || 0;
                const paidNow = numberValue(paidAmountModal);
                const method = paymentMethodModal.value;

                if (method === 'mpesa' && mpesaFlowModal.value === 'stk' && !mpesaPhoneModal.value.trim()) {
                    alert('Enter the customer phone number for STK Push.');
                    mpesaPhoneModal.focus();
                    return;
                }

                if (method === 'credit' && !customerSelect.value) {
                    alert('Select a customer before saving a credit sale.');
                    customerSelect.focus();
                    closePaymentModal();
                    return;
                }

                if (paidNow > total && total > 0) {
                    const shouldContinue = window.confirm('The paid amount is greater than the total. Save anyway?');
                    if (!shouldContinue) {
                        paidAmountModal.focus();
                        return;
                    }
                }

                paymentMethod.value = method;
                mpesaFlowHidden.value = mpesaFlowModal.value;
                mpesaPhoneHidden.value = mpesaPhoneModal.value.trim();
                requestedPaymentAmountHidden.value = paidNow;
                paidInput.value = method === 'mpesa' ? 0 : paidNow;
                referenceField.value = referenceModal.value;
                refreshSummary();
                closePaymentModal();
                HTMLFormElement.prototype.submit.call(form);
            });

            form.addEventListener('submit', (event) => {
                event.preventDefault();

                const hasItem = Array.from(form.querySelectorAll('.product-id')).some((input) => input.value);
                if (!hasItem) {
                    alert('Add at least one product before saving the sale.');
                    form.querySelector('.product-search')?.focus();
                    return;
                }

                refreshSummary();
                openPaymentModal();
            });

            if (paymentMethod.value === 'credit') {
                paidInput.value = 0;
            }

            refreshSummary();
        })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mondi\OneDrive\Documents\Laravel\smart_talma\resources\views/sales/create.blade.php ENDPATH**/ ?>