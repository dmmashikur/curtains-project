 <?php $__env->startSection('title'); ?>
<title><?php echo e($page->seo_title?:websiteTitle($page->name)); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startSection('SEO'); ?>
<meta name="title" property="og:title" content="<?php echo e($page->seo_title?:websiteTitle($page->name)); ?>" />
<meta name="description" property="og:description" content="<?php echo $page->seo_description?:general()->meta_description; ?>" />
<meta name="keywords" content="<?php echo e($page->seo_keyword?:general()->meta_keyword); ?>" />
<meta name="image" property="og:image" content="<?php echo e(asset($page->image())); ?>" />
<meta name="url" property="og:url" content="<?php echo e(route('pageView',$page->slug?:'no-title')); ?>" />
<link rel="canonical" href="<?php echo e(route('pageView',$page->slug?:'no-title')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startPush('css'); ?>
<style>

</style>

<script>
    window.dataLayer = window.dataLayer || [];
    dataLayer.push({
        event: "page_view",
        page_category: "page",
        page_title: "<?php echo e($page->name); ?>",
        page_url: "<?php echo e(route('pageView',$page->slug?:'no-title')); ?>"
    });
</script>

<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<!-- Start of Page Header -->
<div class="page-header" style="background-image: url(<?php echo e(asset($page->image())); ?>); background-position: center; background-size: cover; background-repeat: no-repeat;">
    <div class="overlayPageHeaderNew">
        <div class="container">
            <h1 class="page-title mb-0"><?php echo e($page->name); ?> </h1>
        </div>
    </div>
</div>
<!-- End of Page Header -->

<div class="pageViewContentHrere">
    <div class="container">
        <b><?php echo e($page->short_description); ?></b>
        <hr>
        <?php echo $page->description; ?>

    </div>
</div>

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(welcomeTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/pages/pageView.blade.php ENDPATH**/ ?>