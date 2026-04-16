<div class="table-responsive order_table orderSummryTable">
<table class="table">
    <thead>
        <tr>
            <th class="text-left">Product</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="text-left"><?php echo e($cart->product->name); ?> 
                    <?php if($cart->size): ?>
                    <b>Size:</b> <?php echo e($cart->size); ?>

                    <?php endif; ?>
                    <?php if($cart->color): ?>
                    <b>Color:</b> <?php echo e($cart->color); ?>

                    <?php endif; ?>
                    <span class="product-qty">x <?php echo e($cart->quantity); ?></span></td>
            <td class="text-right"><?php echo e(priceFullFormat($cart->subtotal())); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot>
        <tr>
            <th class="text-left">SubTotal</th>
            <td class="product-subtotal text-right"><?php echo e(priceFullFormat($cartTotalPrice)); ?></td>
        </tr>
        <tr>
            <th class="text-left">VAT</th>
            <td class="product-subtotal text-right"><?php echo e(priceFullFormat($cartTax)); ?></td>
        </tr>
        <tr>
            <th class="text-left">Shipping
                <?php if($isDhaka=='no'): ?>
                <span style="color: #c1bcbc;">
                    (Cocksheet + courier)
                </span>
                <?php endif; ?>
            </th>
            <td class="product-subtotal text-right"><?php echo e(priceFullFormat($shippingCharge)); ?></td>
        </tr>
        <tr>
            <th class="text-left">Discount</th>
            <td class="text-right">
            <?php echo e(priceFullFormat($couponDisc)); ?>

            </td>
        </tr>
        <tr>
            <th class="text-left">Total</th>
            <td class="product-subtotal text-right"><?php echo e(priceFullFormat($grandTotal)); ?></td>
        </tr>
    </tfoot>
</table>
</div>
<div class="payment_method">
    <div class="heading_s1">
        <h4>Payment</h4>
    </div>
    <div class="payment_option">
        <div class="custome-radio">
            <input class="form-check-input" type="radio" name="payment_option" id="handCash" value="handCash" checked="">
            <label class="form-check-label" for="handCash">Cash on Delivery</label>
            <?php if($isDhaka=='no'): ?>
            <p data-method="handCash" class="payment-text mt-2">
                To confirm orders outside Dhaka metro, a 20-30% advance is required. Cash on delivery is available only Dhaka metro area
            </p>
            <?php else: ?>
            <p data-method="handCash" class="payment-text mt-2">You will pay after get your goods items.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<!--<?php echo $__env->make(general()->theme.'.layouts.banglaNote', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>--><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/carts/includes/orderSummery.blade.php ENDPATH**/ ?>