<table class="table table-borderless">
    <tr>
        <td style="border:none;">Sub total</td>
        <td style="border:none;text-align: right;min-width: 130px"><?php echo e(priceFullFormat($cartTotalPrice)); ?></td>
    </tr>
    <!--<tr>-->
    <!--    <td style="border:none;">Vat</td>-->
    <!--    <td style="border:none;text-align: right;"><?php echo e(priceFullFormat($cartTax)); ?></td>-->
    <!--</tr>-->
    <tr>
        <td style="border:none;">Shipping Charge
        <?php if($isDhaka=='no'): ?>
        <span style="color: #c1bcbc;">
            (Cocksheet + courier)
        </span>
        <?php endif; ?>
        </td>
        <td style="border:none;text-align: right;">
        <span class="shippingChang"><?php echo e(priceFullFormat($shippingCharge)); ?></span>
        </td>
    </tr>
    <?php if($couponDisc > 0): ?>
    <tr>
        <td style="border:none;">Discount</td>
        <td style="border:none;text-align: right;">
        <span class="shippingChang"><?php echo e(priceFullFormat($couponDisc)); ?></span>
        </td>
    </tr>
    <?php endif; ?>
    <tr>
        <th style="border-top: 1px solid #c3bfbf;border-bottom: 1px solid #c3bfbf;">Total</th>
        <th style="border-top: 1px solid #c3bfbf;text-align: right;border-bottom: 1px solid #c3bfbf;" ><?php echo e(general()->currency); ?> 
        <span class="grandTotal"><?php echo e(priceFormat($grandTotal)); ?></span>
        </th>
    </tr>
</table><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/carts/includes/orderSummery2.blade.php ENDPATH**/ ?>