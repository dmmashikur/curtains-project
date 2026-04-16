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
        <h1 class="page-title mb-0">Registration </h1>
    </div>
</div>
<!-- End of Page Header -->

<!-- Start of Breadcrumb -->
<nav class="breadcrumb-nav mb-10">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="<?php echo e(route('index')); ?>">Home </a></li>
            <li>Registration </li>
        </ul>
    </div>
</nav>
<!-- End of Breadcrumb -->

<div class="lostregis">
	<div class="container">
	    <div class="row">
	        <div class="col-md-3"></div>
	        <div class="col-md-6">
	            <div class="login-part">
            		<h4 style="color:#444!important;">REGISTER</h4>
            		<?php echo $__env->make(App\Models\General::first()->theme.'.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            		<form action="<?php echo e(route('register')); ?>" method="post">
            		    <?php echo csrf_field(); ?>
            			<label for="name">
            				Name *
            			</label>
            			<div class="form-group form-group-section">
            			    <input type="name" name="name" value="<?php echo e(old('name')); ?>" class="form-control control-section" placeholder="" required="">
            			    <?php if($errors->has('name')): ?>
                                <span style="color:red;display: block;"><?php echo e($errors->first('name')); ?></span>
                            <?php endif; ?>
            			</div>
            
            			<label for="email">
            				Email address *
            			</label>
            			<div class="form-group form-group-section">
            			    <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control control-section" placeholder="" required="">
            			    <?php if($errors->has('email')): ?>
                                <span style="color:red;display: block;"><?php echo e($errors->first('email')); ?></span>
                            <?php endif; ?>
            			</div>
            
            			<label for="password">
            				Password *
            			</label>
            			<div class="form-group form-group-section">
            			    <input type="password" name="password" value="" class="form-control control-section" placeholder="" required="">
            			    <?php if($errors->has('password')): ?>
                                <span style="color:red;display: block;"><?php echo e($errors->first('password')); ?></span>
                            <?php endif; ?>
            			</div>
            
            			<p>
            				Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our
            			</p>
            			<div>
            				<button type="submit" class="btn submitbutton">REGISTER</button>
            			</div>
            		</form>
            		
                    <div class="row">
                        <div class="col-md-12">
                            <a href="<?php echo e(route('login')); ?>">Alrady Have An Account? <span>Log-In</span></a>
                        </div>
                    </div>
            		
        		</div>
	        </div>
	        <div class="col-md-3"></div>
	    </div>

	</div>
</div>

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>

<?php echo $__env->make(general()->theme.'.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/resources/views/auth/register.blade.php ENDPATH**/ ?>