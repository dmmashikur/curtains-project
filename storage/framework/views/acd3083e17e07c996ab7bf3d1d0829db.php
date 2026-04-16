
    <div class="cart-inner" style="flex-direction: column;display: flex;justify-content: space-between;">
        <div class="cart_top">
            <div class="row" style="margin: 0;">
                <div class="col-10" style="padding: 0;">
                    <h4 style="color: black;margin:0;">Shopping Cart</h4>
                </div>
                <div class="col-2" style="padding: 0; text-align: right;">
                    <a href="javascript:void(0)" class="side-modals-close">
                        <svg class="w-[24px] h-[24px]" style="width:24px;height:24px;color: black;" fill="currentColor" stroke="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
                              <path d="M193.94 256L296.5 153.44l21.15-21.15c3.12-3.12 3.12-8.19 0-11.31l-22.63-22.63c-3.12-3.12-8.19-3.12-11.31 0L160 222.06 36.29 98.34c-3.12-3.12-8.19-3.12-11.31 0L2.34 120.97c-3.12 3.12-3.12 8.19 0 11.31L126.06 256 2.34 379.71c-3.12 3.12-3.12 8.19 0 11.31l22.63 22.63c3.12 3.12 8.19 3.12 11.31 0L160 289.94 262.56 392.5l21.15 21.15c3.12 3.12 8.19 3.12 11.31 0l22.63-22.63c3.12-3.12 3.12-8.19 0-11.31L193.94 256z"></path>
                            </svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="cart_media" style="flex: 1;overflow-y: auto;">
            
            <?php if(isset($carts)): ?>
            
            <?php if($carts->count() > 0): ?>
            
                <?php if(general()->minimum_shopping > 0): ?>
                    <div class="freeShipping" style="padding: 10px;border: 1px solid #f1ecec;background: #e8e8e8;border-radius: 5px;">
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
                    
                        // window.dataLayer = window.dataLayer || [];
                        // dataLayer.push({
                        //     event: "view_cart",
                        //     ecommerce: {
                        //         currency: "<?php echo e(general()->currency); ?>", // Currency of the transaction
                        //         value: <?php echo e($grandTotal); ?>, 
                        //         items: [
                        //             <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        //             {
                        //                 <?php if($product =$item->product): ?>
                        //                 item_id: "<?php echo e($product->id); ?>",
                        //                 item_name: "<?php echo e($product->name); ?>",
                        //                 item_category: "<?php echo implode(' - ', $product->productCategories->pluck('name')->toArray()); ?>",
                        //                 item_brand: "<?php echo e($product->brand ? $product->brand->name : ''); ?>",
                        //                 price: "<?php echo e($product->offerPrice()); ?>",
                        //                 quantity: "<?php echo e($item->quantity); ?>",
                                    
                        //                 <?php endif; ?>
                        //             }<?php if(!$loop->last): ?>,<?php endif; ?>
                        //             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        //         ]
                        //     }
                        // });

                    function viewCartDataCall(){
                        window.dataLayer = window.dataLayer || [];
                        dataLayer.push({
                            event: "view_cart",
                            ecommerce: {
                                currency: "<?php echo e(general()->currency); ?>", // Currency of the transaction
                                value: <?php echo e(round($cartTotalPrice)); ?>, 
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
                    }  
                </script>
                
                
               <ul class="cartListMedia">
                   <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                   
                   <li>
                       <?php if($product=$cart->product): ?>
                        <img src="<?php echo e(asset($product->image())); ?>" alt="<?php echo e($product->name); ?>">
                         <?php endif; ?>
                        <div class="item">
                            <?php if($product=$cart->product): ?>
                        <span class="title"><?php echo e($product->name); ?></span>
                         <?php endif; ?>
                        <span class="price"><?php echo e($cart->quantity); ?> X <?php echo e(priceFullFormat($cart->itemprice())); ?></span>
                        <div class="d-flex">
                            <div class="">
                                <div class="cartInput">
                                    <span class="cartUpdate" data-url="<?php echo e(route('changeToCart', [$cart, 'decrement'])); ?>">-</span>
                                    <input type="number" readonly="" class="quantity" value="<?php echo e($cart->quantity); ?>">
                                    <span class="cartUpdate" data-url="<?php echo e(route('changeToCart', [$cart, 'increment'])); ?>">+</span>
                                </div>
                            </div>
                            <span class="remove cartUpdate" data-url="<?php echo e(route('changeToCart', [$cart, 'delete'])); ?>">Remove</span>
                        </div>
                        </div>
                   </li>
                  
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </ul>
           <?php else: ?>
           
           <h2>Empty Is Cart</h2>
           
           <?php endif; ?>
           
           <?php endif; ?>
        </div>
       <div class="cartFooter">
           <?php if(isset($carts)): ?>
           <?php if($carts->count() > 0): ?>
           <!--<div class="" style="display: flex;justify-content: space-between;border-bottom: 1px solid #ede8e8;margin-bottom: 15px;">-->
           <!--    <p style="width: 50%;flex: 0 0 50%;text-align: center;">-->
           <!--        <i class="fa fa-edit"></i>-->
           <!--     <br>-->
           <!--        Note</p>-->
           <!--    <p style="width: 50%;flex: 0 0 50%;text-align: center;">-->
           <!--        <i class="fa fa-ticket"></i>-->
           <!--     <br>-->
           <!--        Coupuon-->
           <!--     </p>-->
           <!--</div>-->
           <div class="" style="display: flex;justify-content: space-between;">
               <h5 style="font-weight: bold;">Subtotal</h5>
               <h4><?php echo e(priceFullFormat($cartTotalPrice)); ?></h4>
           </div>
           <div style="text-align:center;">
               <a href="<?php echo e(route('checkout')); ?>" class="btn orderModal orderModalAction" >
                   <i class="fa fa-shopping-cart"></i>
                   Place Your order here
               </a>
               <a href="<?php echo e(route('carts')); ?>" style="display: block;margin: 10px 0;color: black;">View Cart</a>
           </div>
           <?php endif; ?>
           <?php endif; ?>
       </div>
    </div>

    

    

<?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/layouts/cartModal.blade.php ENDPATH**/ ?>