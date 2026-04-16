<?php if(isset($carts)): ?> 
<?php if($carts->count() > 0): ?>
<div class="col-lg-8 pr-lg-4 mb-6">
    <?php if(general()->minimum_shopping > 0): ?>
        <div class="freeShipping" style="padding: 10px;border: 1px solid #f1ecec;background: #fedbdb;border-radius: 5px;margin-bottom: 8px;">
            <p>
                <?php if($cartTotalPrice >= general()->minimum_shopping): ?>
                <b>Congratulations!</b> You got free shipping
                <?php else: ?>
                You're <b><?php echo e(priceFullFormat(general()->minimum_shopping - $cartTotalPrice)); ?></b> away from free shipping (In Dhaka City)
                <?php endif; ?>
            </p>
            <?php
                $perchant =round(($cartTotalPrice / general()->minimum_shopping) * 100);
                if($perchant > 100){
                $perchant   =100;
                }
            ?>
            <div class="progress" style="background: #fca6a6;">
                <div class="progress-bar" role="progressbar" style="width: <?php echo e($perchant); ?>%;" aria-valuenow="<?php echo e($perchant); ?>" aria-valuemin="0" aria-valuemax="100"><?php echo e($perchant); ?>%</div>
            </div>
        </div>
    <?php endif; ?>
<script>

            window.dataLayer = window.dataLayer || [];
            dataLayer.push({
                event: "view_cart",
                ecommerce: {
                    currency: "<?php echo e(general()->currency); ?>", // Currency of the transaction
                    value: <?php echo e($cartTotalPrice); ?>, 
                    items: [
                        <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        {
                            <?php if($product =$item->product): ?>
                            item_id: "<?php echo e($product->id); ?>",
                            item_name: "<?php echo e($product->name); ?>",
                            item_category: "<?php echo implode(' - ', $product->productCategories->pluck('name')->toArray()); ?>",
                            item_brand: "<?php echo e($product->brand ? $product->brand->name : ''); ?>",
                            price: "<?php echo e($product->offerPrice()); ?>",
                            quantity: "<?php echo e($item->quantity); ?>",
                        
                            <?php endif; ?>
                        }<?php if(!$loop->last): ?>,<?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    ]
                }
            });
    </script>
    <div class="table-responsive">
        <table class="shop-table cart-table">
            <thead>
                <tr>
                    <th class="product-name"><span>Product </span></th>
                    <th></th>
                    <th class="product-price"><span>Price</span></th>
                    <th class="product-quantity"><span>Sq Ft</span></th>
                    <th class="product-subtotal"><span>Subtotal</span></th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="product-thumbnail">
                        <div class="p-relative">
                            <?php if($product=$cart->product): ?>
                            <a href="<?php echo e(route('productView',$product->slug?:Str::slug($product->name))); ?>">
                                <figure>
                                    <img src="<?php echo e(asset($product->image())); ?>" alt="<?php echo e($product->name); ?>" />
                                </figure>
                            </a>
                            <?php endif; ?>
                            <button type="button" class="btn btn-close cartUpdate" data-url="<?php echo e(route('changeToCart', [$cart, 'delete'])); ?>"><i class="fa fa-times" aria-hidden="true"></i></button>
                        </div>
                    </td>
                    <td class="product-name">
                        <?php if($product=$cart->product): ?>
                        <a href="<?php echo e(route('productView',$product->slug?:Str::slug($product->name))); ?>">
                            <?php echo e($product->name); ?>

                        </a>
                        <br />
                        <?php endif; ?> 
                        <?php if($cart->color): ?>
                        <b>Height:</b> <?php echo e($cart->color); ?> Inch.
                        <?php endif; ?>
                        <?php if($cart->size): ?>
                        <b>Width:</b> <?php echo e($cart->size); ?>  Inch.
                        <?php endif; ?> 
                        
                    </td>
                    <td class="product-price"><span class="amount"><?php echo e(priceFullFormat($cart->itemprice())); ?></span></td>
                    <td class="product-quantity">
                        <?php echo e($cart->quantity); ?>

                        <!--<div class="input-group">-->
                        <!--    <button type="button" class="quantity-minus w-icon-minus cartUpdate" data-url="<?php echo e(route('changeToCart', [$cart, 'decrement'])); ?>">-</button>-->
                        <!--    <input class="form-control" value="<?php echo e($cart->quantity); ?>" type="number" min="1" max="100000" />-->
                        <!--    <button type="button" class="quantity-plus w-icon-plus cartUpdate" data-url="<?php echo e(route('changeToCart', [$cart, 'increment'])); ?>">+</button>-->
                        <!--</div>-->
                    </td>
                    <td class="product-subtotal">
                        <span class="amount"><?php echo e(priceFullFormat($cart->subtotal())); ?></span>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td colspan="3" style="text-align:right;">Total</td>
                    <td><?php echo e(priceFormat($carts->sum('quantity'))); ?> Sq ft</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
         
         
         
    
    
    

    
</div>

<div class="col-lg-4 sticky-sidebar-wrapper">
    <div class="pin-wrapper">
        <div class="sticky-sidebar">
            <div class="cart-summary">
                <h3 class="cart-title">Cart Totals</h3>
                <br />
                <div class="cart-subtotal d-flex align-items-center justify-content-between">
                    <label class="ls-25">Subtotal</label>
                    <span><?php echo e(priceFullFormat($cartTotalPrice)); ?></span>
                </div>
                <div class="cart-subtotal d-flex align-items-center justify-content-between">
                    <label class="ls-25">VAT(+)</label>
                    <span><?php echo e(priceFullFormat($cartTax)); ?></span>
                </div>
                <div class="cart-subtotal d-flex align-items-center justify-content-between">
                    <label class="ls-25">Discount(-)</label>
                    <span><?php echo e(priceFullFormat($couponDisc)); ?></span>
                </div>
                
                <hr class="divider mb-6" />
                <div class="order-total d-flex justify-content-between align-items-center">
                    <label>Total</label>
                    <span class="ls-50"><?php echo e(priceFullFormat($grandTotal)); ?></span>
                </div>
                <a href="<?php echo e(route('checkout')); ?>" class="btn btn-primary btn-lg w-100 mt-4 btn-block btn-icon-right btn-rounded btn-checkout"> Proceed to checkout<i class="w-icon-long-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="col-lg-12 pr-lg-12 mb-6">
    <div class="emptyCart">
        <p class="text-center">Cart is Empty</p>
    </div>
</div>
<?php endif; ?> <?php endif; ?><?php /**PATH /home/curtains/public_html/resources/views/welcome/carts/includes/cartItems.blade.php ENDPATH**/ ?>