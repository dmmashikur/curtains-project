 <?php $__env->startSection('title'); ?>
<title><?php echo e(general()->title); ?> | <?php echo e(general()->subtitle); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startSection('SEO'); ?>
<meta name="description" content="<?php echo general()->meta_description; ?>" />
<meta name="keywords" content="<?php echo e(general()->meta_keyword); ?>" />
<meta property="og:title" content="<?php echo e(general()->meta_title); ?>" />
<meta property="og:description" content="<?php echo general()->meta_description; ?>" />
<meta property="og:image" content="<?php echo general()->meta_description; ?>" />
<meta property="og:url" content="<?php echo e(route('index')); ?>" />
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>

<style>
.padding_eight_all.bg-white {
    padding: 30px;
    box-shadow: 0px 0px 10px #ccc;
}

ul.btn-login.list_none.text-center li {
    display: inline-block;
}

.chek-form {
    margin-bottom: 20px;
    color: #444;
}

.different_login {
    text-align: center;
    color: #444;
}

.form-note.text-center {
    color: #444;
}
button.btn.btn-fill-out.btn-block {
    border: 1px solid #ccc;
}
</style>

<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<!-- Start of Page Header -->
<div class="page-header">
    <div class="container">
        <h1 class="page-title mb-0">Log-In </h1>
    </div>
</div>
<!-- End of Page Header -->

<!-- START MAIN CONTENT -->
<div class="main_content mb-5">

    <!-- START LOGIN SECTION -->
    <div class="login_register_wrap section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-md-10">
                    <div class="login_wrap">
                        <div class="padding_eight_all bg-white">
                            <div class="heading_s1">
                                <h3 style="color:#444!important;">Login</h3>
                            </div>
                            <br>
                            <form action="<?php echo e(route('login')); ?>" method="post">
                            <?php echo csrf_field(); ?>
                            <?php if($errors->has('username')): ?>
                                <span style="color:red;display: block;"><?php echo e($errors->first('username')); ?></span>
                            <?php endif; ?>
                            <?php if($errors->has('password')): ?>
                                <span style="color:red;display: block;"><?php echo e($errors->first('password')); ?></span>
                            <?php endif; ?>
                            <?php if(session('loginfail')): ?>
                            <span style="color:red;display: block;"><?php echo e(session('loginfail')); ?></span>
                            <?php endif; ?>
                            <?php if(session('loginfailP')): ?>
                            <span style="color:red;display: block;"><?php echo e(session('loginfailP')); ?></span>
                            <?php endif; ?>
                                <div class="form-group mb-3">
                                    <input type="text" required="" class="form-control" value="<?php echo e(old('username')); ?>" name="username" placeholder="Your Email">
                                </div>
                                <div class="form-group mb-3">
                                    <input class="form-control" required="" type="password" name="password" placeholder="Password">
                                </div>
                                <div class="login_footer form-group mb-3">
                                    <div class="chek-form">
                                        <div class="custome-checkbox">
                                            <input class="form-check-input" type="checkbox" name="remember" id="exampleCheckbox1" value="">
                                            <label class="form-check-label" for="exampleCheckbox1"><span>Remember me</span></label>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(route('forgotPassword')); ?>">Forgot password?</a>
                                </div>
                                <div class="form-group mb-3">
                                    <button type="submit" class="btn btn-fill-out btn-block" name="login">Log in</button>
                                </div>
                            </form>
                            <div class="form-note text-center">Don't Have an Account? <a href="<?php echo e(route('register')); ?>">Sign up now</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END LOGIN SECTION -->
</div>
<!-- END MAIN CONTENT -->



<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(general()->theme.'.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/auth/login.blade.php ENDPATH**/ ?>