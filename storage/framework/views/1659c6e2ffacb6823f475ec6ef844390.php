 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle($category->seo_title?:$category->name)); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startSection('SEO'); ?>
<meta name="title" property="og:title" content="<?php echo e(websiteTitle($category->seo_title?:$category->name)); ?>" />
<meta name="description" property="og:description" content="<?php echo $category->seo_description?:general()->meta_description; ?>" />
<meta name="keywords" content="<?php echo e($category->seo_keyword?:general()->meta_keyword); ?>" />
<meta name="image" property="og:image" content="<?php echo e(asset(general()->favicon())); ?>" />
<meta name="url" property="og:url" content="<?php echo e(route('productCategory',$category->slug?:'no-title')); ?>" />
<link rel="canonical" href="<?php echo e(route('productCategory',$category->slug?:'no-title')); ?>">
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style>
.main-content{
    margin-top: 120px;
}
</style>
<script>
    window.dataLayer = window.dataLayer || [];
    dataLayer.push({
        event: "page_view",
        page_category: "category",
        page_title: "<?php echo e($category->name); ?>",
        page_url: "<?php echo e(route('productCategory',$category->slug?:'no-title')); ?>"
    });
    
    // dataLayer.push({
    //     event: "view_item_list",
    //     ecommerce: {
    //         items: [
    //             <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    //             {
    //                 item_id: "<?php echo e($product->id); ?>",
    //                 item_name: "<?php echo e($product->name); ?>",
    //                 currency: "<?php echo e(general()->currency); ?>",
    //                 item_category: "<?php echo implode(' - ', $product->productCategories->pluck('name')->toArray()); ?>", // Concatenate categories
    //                 item_brand: "<?php echo e($product->brand?$product->brand->name:''); ?>",
    //                 price: "<?php echo e($product->offerPrice()); ?>",
    //                 quantity: "<?php echo e($product->quantity?:999); ?>",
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
<?php $__env->stopPush(); ?>
<?php $__env->startSection('contents'); ?>

<!-- Start of Page Content -->
 <div class="page-content mb-10">
     <div class="shop-default-banner shop-boxed-banner banner d-flex align-items-center mb-6" style="background-image: url(<?php echo e(asset($category->banner())); ?>); background-color: #FFC74E;">
         <div class="banner-content">
             <h3 class="banner-title text-white text-uppercase font-weight-bolder ls-10"><?php echo e($category->name); ?> </h3>
         </div>
     </div>
     <!-- End of Shop Banner -->
     <div class="container">
         <!-- Start of Shop Content -->
         <div class="shop-content">
             <!-- Start of Shop Main Content -->
             <div class="main-content">
                 <div class="row">
                     <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <div class="col-md-3 col-6" style="padding: 10px;">
                        <?php echo $__env->make(welcomeTheme().'products.includes.productCard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                     </div>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 </div>
                 <?php echo e($products->links('pagination')); ?>

             </div>
             <!-- End of Shop Main Content -->
         </div>
         <!-- End of Shop Content -->
     </div>
 </div>
 <!-- End of Page Content -->

<?php $__env->stopSection(); ?> 
<?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(welcomeTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/products/categoryProducts.blade.php ENDPATH**/ ?>