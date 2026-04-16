 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle($post->seo_title?:$post->name)); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startSection('SEO'); ?>
<meta name="title" property="og:title" content="<?php echo e(websiteTitle($post->seo_title?:$post->name)); ?>" />
<meta name="description" property="og:description" content="<?php echo $post->seo_description?:general()->meta_description; ?>" />
<meta name="keywords" content="<?php echo e($post->seo_keyword?:general()->meta_keyword); ?>" />
<meta name="image" property="og:image" content="<?php echo e(asset($post->image())); ?>" />
<meta name="url" property="og:url" content="<?php echo e(route('blogView',$post->slug?:'no-title')); ?>" />
<link rel="canonical" href="<?php echo e(route('blogView',$post->slug?:'no-title')); ?>">
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style>

</style>
<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<!-- Start of Page Header -->
<div class="page-header">
    <div class="overlayPageHeaderNew">
        <div class="container">
            <h1 class="page-title mb-0"><?php echo e($post->name); ?></h1>
        </div>
    </div>
</div>
<!-- End of Page Header -->

<div class="blogPage-content">
    <div class="container">
        <img class="blogImg" src="<?php echo e(asset($post->image())); ?>" alt="Blog" />
        <div class="post-details">
            <h2 class="post-title"><?php echo e($post->name); ?></h2>
            <p><?php echo $post->description; ?></p>
        </div>
        <!-- End Post -->
    </div>
</div>
<!-- End of Page Content -->

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(welcomeTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/blogs/blogView.blade.php ENDPATH**/ ?>