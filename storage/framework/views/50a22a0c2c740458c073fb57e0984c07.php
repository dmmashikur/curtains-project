
<?php $__env->startSection('title'); ?>
<title>Theme Setting - <?php echo e(general()->title); ?> | <?php echo e(general()->subtitle); ?></title>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>

<style type="text/css">
	.ProductGridSection {
    border: 1px solid gray;
    padding: 5px;
    text-align: center;
    }
	
	.ProductGrid {
    min-height: 120px;
    }
    
    .ProductGrid img {
    max-width: 100%;
    max-height: 115px;
    }
</style>

<?php $__env->stopPush(); ?>
<?php $__env->startSection('contents'); ?>


<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
     <h3 class="content-header-title mb-0">Theme Setting</h3>
     <div class="row breadcrumbs-top">
       <div class="breadcrumb-wrapper col-12">
         <ol class="breadcrumb">
           <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a>
           </li>
           <li class="breadcrumb-item active">Theme Setting</li>
         </ol>
       </div>
     </div>
   </div>
   <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
     <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
       	<a class="btn btn-outline-primary reloadPage1" href="<?php echo e(route('admin.themeSetting')); ?>">
       		<i class="fa-solid fa-rotate"></i>
       	</a>
     </div>
   </div>
</div>
 
	

 <div class="content-body"><!-- Basic Elements start -->
	 <section class="basic-elements">
	     <div class="row">
	         <div class="col-md-12">
	         	 <?php echo $__env->make('admin.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	             <div class="card">
	             	<div class="card-header " style="border-bottom: 1px solid #e3ebf3;">
						<h4 class="card-title">theme Setting</h4>
					</div>
	                <div class="card-content">
	                     <div class="card-body">
	                         <h2>Home Page Banner</h2>
	                         <br>
	                         <div class="row">
	                             <?php $__currentLoopData = $offerBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offerBanner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	                             <div class="col-md-6">
	                                 <img src="<?php echo e(asset($offerBanner->image())); ?>" style="max-width:100%;">
	                                 <a class="btn btn-sm btn-info" href="javascript:void(0)" data-toggle="modal" data-target="#updateBanner_<?php echo e($offerBanner->id); ?>"><i class="fa fa-edit"></i> Edit</a>
	                             </div>
	                             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	                         </div>
	                         <hr>

	                         
	                     
	                 </div>
	             </div>

	         </div>
	     </div>
	 </section>
	 <!-- Basic Inputs end -->
</div>

<?php $__currentLoopData = $offerBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offerBanner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<!-- Modal -->
<div class="modal fade text-left" id="updateBanner_<?php echo e($offerBanner->id); ?>" tabindex="-1" >
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?php echo e(route('admin.themeSettingAction',['banner-update',$offerBanner->id])); ?>" method="post" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel1">Update Banner</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times; </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Banner One</label>
                        <input type="file" accept="image/*" class="form-control <?php echo e($errors->has('banner_img')?'error':''); ?>" name="banner_img" />
                    </div>
                    <div class="form-group">
                        <label>Banner Title</label>
                        <input type="text" class="form-control" placeholder="Banner Title" name="banner_title" value="<?php echo e($offerBanner->name); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Banner Short Description</label>
                        <input type="text" class="form-control" placeholder="Banner Description" name="banner_shortDes" value="<?php echo e($offerBanner->content); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Banner Link</label>
                        <input type="text" class="form-control <?php echo e($errors->has('banner_link')?'error':''); ?>" name="banner_link" placeholder="Enter Banner Link" value="<?php echo e($offerBanner->banner_link); ?>" />
                    </div>
                    
                    <div class="form-group">
                        <label for="bannerStatus">User Status</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" name="status" id="bannerStatus" <?php echo e($offerBanner->status=='active'?'checked':''); ?> />
                            <label class="custom-control-label" for="bannerStatus">User Active</label>
                        </div>
                        <?php if($errors->has('status')): ?>
                        <p style="color: red; margin: 0;"><?php echo e($errors->first('status')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/admin/theme-setting/themeSetting.blade.php ENDPATH**/ ?>