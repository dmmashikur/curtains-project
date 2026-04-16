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
    .login-part {
    padding: 30px;
    background-color: #eee;
    color: #444;
    margin-bottom: 40px;
}

button.btn.submitbutton {
    margin: 15px 0;
}

.login-part .form-control {
    border: 1px solid #d3d3d3;
    margin-bottom: 20px;
    color: #444;
    margin-top: 7px;
}
</style>

<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<!-- Start of Page Header -->
<div class="page-header">
    <div class="container">
        <h1 class="page-title mb-0">Forget Password </h1>
    </div>
</div>
<!-- End of Page Header -->

<!-- Start of Breadcrumb -->

<!-- End of Breadcrumb -->

<div class="lostpass">
	<div class="container">
    	<div class="row">
    	    <div class="col-md-3"></div>
    	    <div class="col-md-6">
    	        <div class="login-part">
    	            <p style="color: black !important;">
            			Lost your password? Please enter your username or email address. You will receive a link to create a new password via email.
            		</p>
            
            		<form  method="POST" action="<?php echo e(route('forgotPassword')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo $__env->make(App\Models\General::first()->theme.'.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        
            			<label for="email">
            				 Email*
            			</label>
            			<div class="form-group form-group-section">
            			    <input type="email" name="emailormobile" value="<?php echo e(old('emailormobile')); ?>" class="form-control control-section" placeholder="Enter Your Email" required="">
            			    <?php if($errors->has('emailormobile')): ?>
                                <span style="color:red;display: block;"><?php echo e($errors->first('emailormobile')); ?></span>
                            <?php endif; ?>
            			</div>
            			<div>
            				<button type="submit" class="btn submitbutton">RESET PASSWORD</button>
            			</div>
            		</form>
    	        </div>
    	    </div>
    	    <div class="col-md-3"></div>
    	</div>
	</div>
</div>

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(general()->theme.'.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/resources/views/auth/forget-password.blade.php ENDPATH**/ ?>