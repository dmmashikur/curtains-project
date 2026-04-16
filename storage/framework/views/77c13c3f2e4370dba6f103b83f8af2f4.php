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
<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<div class="lostpass">
	<div class="lostpassheader">
		<h3>My Account</h3>
		<p>Sign Up</p>
	</div>
	<div class="container">
		<p>
			Lost your password? Please enter your username or email address. You will receive a link to create a new password via email.
		</p>

		<form class="form-horizontal form-simple" action="<?php echo e(route('resetPasswordCheck')); ?>" method="post">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="token" value="<?php echo e($token); ?>">
            <div>
                <?php if($errors->has('name')): ?>
                    <span style="color:red;display: block;"><?php echo e($errors->first('name')); ?></span>
                <?php endif; ?>
                <?php if($errors->has('password')): ?>
                    <span style="color:red;display: block;"><?php echo e($errors->first('password')); ?></span>
                <?php endif; ?>
                <?php echo $__env->make(App\Models\General::first()->theme.'.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            
			<label for="verifycode">
				 Verify Code*
			</label>
			<div class="form-group form-group-section">
			    <input type="number" class="form-control form-control-lg" value="<?php echo e(request()->code?:old('verifycode')); ?>" name="verifycode" placeholder="Enter Verifycode" autocomplete="off" required="" />
			    <?php if($errors->has('verifycode')): ?>
                    <span style="color:red;display: block;"><?php echo e($errors->first('verifycode')); ?></span>
                <?php endif; ?>
			</div>
			<label for="password">
				 Password *
			</label>
			<div class="form-group form-group-section">
			    <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Enter Password" required="" />
			 <?php if($errors->has('password')): ?>
                    <span style="color:red;display: block;"><?php echo e($errors->first('password')); ?></span>
                <?php endif; ?>
			</div>
			<div>
				<button type="submit" class="btn submitbutton">RESET PASSWORD</button>
			</div>
		</form>
	</div>
</div>



<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?> <?php $__env->stopPush(); ?>
<?php echo $__env->make(general()->theme.'.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/resources/views/auth/confirm-password.blade.php ENDPATH**/ ?>