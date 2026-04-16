<table class="table tableInfo">
    <thead>
        <tr>
            <th style="text-align:left;">Window</th>
            <th style="width: 130px;min-width: 130px;">Height (Inch.)</th>
            <th style="width: 130px;min-width: 130px;">Width (Inch.)</th>
            <th style="width: 120px;min-width: 120px;">Sq Ft</th>
        </tr>
    </thead>
    <tbody class="tableBody">
        <?php if($product->addCarts()->count() > 0): ?>
        <?php $__currentLoopData = $product->addCarts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$icart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td>Window <?php echo e($i+1); ?></td>
            <td><?php echo e($icart->color); ?></td>
            <td><?php echo e($icart->size); ?></td>
            <td>
                <?php echo e($icart->quantity); ?>

                <span class="remove btn btn-danger btn-sm ml-2" data-url="<?php echo e(route('changeToCart',[$icart->id,'delete'])); ?>"  >
                    <i class="fa fa-times"></i>
                </span>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
        <tr>
            <td colspan="4" style="text-align:center;">No Window Add</td>
        </tr>
        <?php endif; ?>
    </tbody>
    <tr>
        <th colspan="3" style="text-align:left;">Total</th>
        <th class="totalSqft"><?php echo e(priceFormat($product->addCarts()->sum('quantity'))); ?> Sq Ft</th>
    </tr>
</table>
<div style="text-align:center;">
    <a href="<?php echo e(route('carts')); ?>" class="btn btn-outline-primary btn-lg">Buy Now</a>
</div><?php /**PATH /home/curtains/public_html/resources/views/welcome/carts/includes/cartProduct.blade.php ENDPATH**/ ?>