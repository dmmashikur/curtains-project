


  
                
                
             <div class="product-card" data-category="electrical">
                
                            <a href="<?php echo e(route('productView', $product->slug ?: Str::slug($product->name))); ?>"
                               class="product-card-link">
                
                                <div class="product-image">
                                    <img src="<?php echo e(asset($product->image())); ?>" alt="<?php echo e($product->name); ?>">
                                    <div class="product-overlay">
                                        <span class="product-overlay-btn">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                
                                <div class="product-info">
                                    <h4><?php echo e($product->name); ?></h4>
                                    <p><?php echo $product->short_description; ?></p>
                                    <p class="product-price">
                                        <?php echo e(priceFullFormat($product->offerPrice())); ?>

                                    </p>
                                </div>
                            </a>
                
                            <div class="product-actions">
                                <a href="javascript:void(0)"
                                   data-id="<?php echo e($product->id); ?>"
                                   data-url="<?php echo e(route('addToCart', $product->id)); ?>"
                                   title="Add to cart"
                                   onclick='addToCart(<?php echo json_encode($product, 15, 512) ?>)'
                                   class="btn btn-primary addcart btn-cart add-to-cart-btn">
                                    <span class="load-more-overlay"></span>
                                    Add To Cart
                                </a>
                                <button class="sg copyUrl" style="z-index: 999;" data-url="<?php echo e(route('productView', $product->slug ?: Str::slug($product->name))); ?>"> <i class="fa-solid fa-share-nodes"></i></button>
                            </div>
                
                        </div><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/products/includes/productCard.blade.php ENDPATH**/ ?>