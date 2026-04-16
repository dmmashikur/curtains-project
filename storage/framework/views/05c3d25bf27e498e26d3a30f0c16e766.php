 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Dashboard')); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startSection('SEO'); ?>
<meta name="title" property="og:title" content="<?php echo e(websiteTitle('Dashboard')); ?>" />
<meta name="description" property="og:description" content="<?php echo general()->meta_description; ?>" />
<meta name="keywords" content="<?php echo e(general()->meta_keyword); ?>" />
<meta name="image" property="og:image" content="<?php echo e(asset(general()->logo())); ?>" />
<meta name="url" property="og:url" content="<?php echo e(route('customer.dashboard')); ?>" />
<link rel="canonical" href="<?php echo e(route('customer.dashboard')); ?>">
<?php $__env->stopSection(); ?> 
<?php $__env->startPush('css'); ?>
<style>
 main.main {
    min-height: 0 !important;
}
p.greeting {
    margin: 20px 0 0;
}
.text-dark {
    color: #444 !important;
}
.text-primary {
    color: #e6903f !important;
}
#account-dashboard .icon-box {
    padding: 4rem 2rem;
    border: 1px solid #e6903f;
    border-radius: 3px;
    transition: all 0.4s;
}
.my-account .nav-link, .my-account .link-item {
    margin-bottom: 0 !important;
    padding: 1.7rem 0 1.6rem !important;
    font-size: 1.6rem !important;
    text-transform: none !important;
    border-bottom: 1px solid #e6903f !important;
}

.icon-box-icon i {
    font-size: 70px;
    font-weight: 400;
    line-height: 1;
}
.icon-box p {
    font-size: 1.3rem;
    word-break: break-word;
    margin: 0;
    line-height: 1.2;
    color: #444 !important;
}
.nav-link {
    color: #444 !important;
}
.link-item a.active {
    color: #e89340 !important;
}
.link-item a {
    display: block;
    background-color: aqua;
    font-weight: bold;
    margin: 10px 10px 17px 0px;
    border-radius: 5px;
    color: #444;
    padding: 10px;
}
.tab-vertical .tab-content {
    border-top: none !important;
}
</style>
<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<!-- Start of Page Header -->
<div class="page-header">
    <div class="overlayPageHeaderNew">
        <div class="container">
            <h1 class="page-title mb-0">My Account</h1>
        </div>
    </div>
</div>
<!-- End of Page Header -->

<div class="page-content pt-2">
    <div class="container">
        <div class="tab tab-vertical row gutter-lg">
            <?php echo $__env->make(welcomeTheme().'.customer.includes.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="tab-content mb-6">
                <div class="tab-pane active in" id="account-dashboard">
                    <p class="greeting">
                        Hello
                        <span class="text-dark font-weight-bold"><?php echo e($user->name); ?></span>
                        (not
                        <span class="text-dark font-weight-bold"><?php echo e($user->name); ?></span>? <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-primary">Log out</a>)
                    </p>
                    <br>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                            <a href="<?php echo e(route('customer.myOrders')); ?>" class="link-to-tab">
                                <div class="icon-box text-center">
                                    <span class="icon-box-icon icon-orders">
                                        <i class="w-icon-orders"></i>
                                    </span>
                                    <div class="icon-box-content">
                                        <p class="text-uppercase mb-0">Orders</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                            <a href="<?php echo e(route('customer.profile')); ?>" class="link-to-tab">
                                <div class="icon-box text-center">
                                    <span class="icon-box-icon icon-account">
                                        <i class="w-icon-user"></i>
                                    </span>
                                    <div class="icon-box-content">
                                        <p class="text-uppercase mb-0">Account Details</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                            <a href="<?php echo e(route('myWishlist')); ?>" class="link-to-tab">
                                <div class="icon-box text-center">
                                    <span class="icon-box-icon icon-wishlist">
                                        <i class="w-icon-heart"></i>
                                    </span>
                                    <div class="icon-box-content">
                                        <p class="text-uppercase mb-0">Wishlist</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(welcomeTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/customer/dashboard.blade.php ENDPATH**/ ?>