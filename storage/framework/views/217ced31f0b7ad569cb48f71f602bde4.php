 
<?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle()); ?></title>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('SEO'); ?>
<meta name="title" property="og:title" content="<?php echo e(general()->meta_title); ?>" />
<meta name="description" property="og:description" content="<?php echo general()->meta_description; ?>" />
<meta name="keyword" property="og:keyword" content="<?php echo e(general()->meta_keyword); ?>" />
<meta name="image" property="og:image" content="<?php echo e(asset(general()->favicon())); ?>" />
<meta name="url" property="og:url" content="<?php echo e(route('index')); ?>" />
<link rel="canonical" href="<?php echo e(route('index')); ?>">
<?php $__env->stopSection(); ?> 
<?php $__env->startPush('css'); ?>
<script type="application/ld+json">
    { 
    "@context": "https://schema.org", 
    "@type": "WebPage", 
    "url": "<?php echo e(route('index')); ?>", 
    "name": "<?php echo e(websiteTitle()); ?>",
    "author": {
        "@type": "Webpage",
        "name": "<?php echo e(websiteTitle()); ?>"
    },
    "description": "<?php echo general()->meta_description; ?>"
    }
</script>


<script>
        
      
            window.dataLayer = window.dataLayer || [];
    
            dataLayer.push({
                event: "page_view",
                page_category: "Homepage",
                page_title: "<?php echo e(websiteTitle()); ?>",
                page_url: "<?php echo e(route('index')); ?>"
            });
    
            
            // dataLayer.push({
            //     event: "view_item_list",
            //     ecommerce: {
            //         items: [
            //             <?php $__currentLoopData = $mostSalesCollection; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            //             {
            //                 item_id: "<?php echo e($product->id); ?>",
            //                 item_name: "<?php echo e($product->name); ?>",
            //                 currency: "<?php echo e(general()->currency); ?>",
            //                 item_category: "<?php echo implode(' - ', $product->productCategories->pluck('name')->toArray()); ?>", // Concatenate categories
            //                 item_brand: "<?php echo e($product->brand?$product->brand->name:''); ?>",
            //                 price: "<?php echo e($product->offerPrice()); ?>",
            //                 quantity: "<?php echo e($product->quantity?:9999); ?>",
            //                 index: "<?php echo e($index + 1); ?>" // Index starts at 1
            //             }<?php if(!$loop->last): ?>,<?php endif; ?>
            //             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            //         ]
            //     }
            // });


    
        function addToCart(product) {
            window.dataLayer = window.dataLayer || [];
            dataLayer.push({
                event: "add_to_cart",
                ecommerce: {
                    items: [{
                        item_id: product.id,
                        item_name: product.name,
                        item_category: product.category_name,
                        price: product.final_price,
                        quantity: 1
                    }]
                }
            });
        }
    
    
</script>

<style>
    
    .categoryTab .row{
        margin:0 -10px;
    }
    
    .categoryTab .row .col-md-3{
        padding: 10px;
    }
    @media only screen and (max-width: 767px){
       .categoryTab .row{
            margin:0 -5px;
        }
        
        .categoryTab .row .col-md-3{
            padding: 5px;
        } 
    }
</style>



<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<?php echo $__env->make(welcomeTheme().'layouts.slider', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>



    
<?php if($videoGallerys): ?>
<div>
    <div class="container py-5">
    <div class="row align-items-center">
        
       
        <?php $__currentLoopData = $videoGallerys->galleryImages()->where('file_type',5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6">
            <div class="video-wrapper">
                <video id="myVideo" controls>
                    <source src="<?php echo e(asset($img->file_url)); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <button class="play-btn" onclick="playVideo()">▶</button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
    </div>
</div>
</div>
<?php endif; ?>
    



    <!-- Featured Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Products</h2>
                <p>Discover our latest products with amazing features</p>
            </div>
            <div class="row">
                <!-- Product 1 -->
                
                
                
                
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="ctgName">
                        <h4><?php echo e($ctg->name); ?></h4>
                        
                    </div>
     
     
     
     
     <?php
     
     $products = App\Models\Post::latest()->whereHas('ctgProducts',function($q) use($ctg){
        $q->where('reff_id',$ctg->id);
      })
    ->where('status','active')
    ->where('fetured',true)
      ->get();
     
     ?>
                
                
                
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-md-6 mb-4">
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
                                        <?php echo e(priceFullFormat($product->offerPrice())); ?>/Square feet
                                    </p>
                                </div>
                            </a>
                
                            <div class="product-actions">
                                <a href="<?php echo e(route('productView', $product->slug ?: Str::slug($product->name))); ?>"
                                   title="Add to cart"
                                   class="btn btn-primary addcart btn-cart add-to-cart-btn">
                                    Add To Cart
                                </a>
                                <!--<a href="javascript:void(0)"-->
                                <!--   data-id="<?php echo e($product->id); ?>"-->
                                <!--   data-url="<?php echo e(route('addToCart', $product->id)); ?>"-->
                                <!--   title="Add to cart"-->
                                <!--   onclick='addToCart(<?php echo json_encode($product, 15, 512) ?>)'-->
                                <!--   class="btn btn-primary addcart btn-cart add-to-cart-btn">-->
                                <!--    <span class="load-more-overlay"></span>-->
                                <!--    Add To Cart-->
                                <!--</a>-->
                                <button class="sg copyUrl" style="z-index: 999;" data-url="<?php echo e(route('productView', $product->slug ?: Str::slug($product->name))); ?>"> <i class="fa-solid fa-share-nodes"></i></button>
                            </div>
                
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

              
            </div>

        </div>
    </section>










<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(welcomeTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/resources/views/welcome/index.blade.php ENDPATH**/ ?>