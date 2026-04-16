
<?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Attributes List')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('css'); ?>
<style type="text/css">

</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('contents'); ?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
     <h3 class="content-header-title mb-0">Attributes List</h3>
     <div class="row breadcrumbs-top">
       <div class="breadcrumb-wrapper col-12">
         <ol class="breadcrumb">
           <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a>
           </li>
           <li class="breadcrumb-item active">Attributes List</li>
         </ol>
       </div>
     </div>
   </div>
   <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
     <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
       	<a class="btn btn-outline-primary reloadPage1" href="<?php echo e(route('admin.productsAttributes')); ?>">
       		<i class="fa-solid fa-rotate"></i>
       	</a>
     </div>
   </div>
</div>
 
	

	         		<?php echo $__env->make('admin.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	         		

	             <div class="card">
	             	<div class="card-header " style="border-bottom: 1px solid #e3ebf3;">
					 	<h4 class="card-title">Attributes List</h4>
				 	</div>
	                 <div class="card-content">
	                     <div class="card-body">
		                     <div class="table-responsive">

		                     	<table class="table table-striped table-bordered table-hover" >
								    <thead>
								        <tr>
								            <th style="min-width: 60px;">SL</th>
								            <th>Attributes Name</th>
								            <th>Type</th>
								            <th width="25%">Action</th>
								        </tr>
								    </thead>
								    <tbody>
								        <?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$attribute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								        <tr>
								            <td>
								            <?php echo e($i+1); ?>

								            </td>
								            <td>
								            <span>
								                <a href="" target="_blank"><?php echo e($attribute->name); ?></a></span><br>
								                <?php if($attribute->status=='active'): ?>
								               <span><i class="fa fa-check" style="color: #1ab394;"></i></span>
								               <?php else: ?>
								               <span><i class="fa fa-times" style="color: #ed5565;"></i></span>
								               <?php endif; ?>

								                <span style="font-size: 10px;"><i class="fa fa-user" style="color: #1ab394;"></i>
								                <?php echo e($attribute->user?$attribute->user->name:'No Author'); ?>

								              </span>
								            </td>
								            <td>
								            	<?php if($attribute->view==2): ?>
								            	<span>Color</span>
								            	<?php elseif($attribute->view==3): ?>
								            	<span>Image</span>
								            	<?php else: ?>
								            	<span>Text</span>
								            	<?php endif; ?> 
								            	(<?php echo e($attribute->subAttributes->count()); ?> items)
								            </td>
								            <td class="center">
								                <a href="<?php echo e(route('admin.productsAttributesAction',['edit',$attribute->id])); ?>" class="btn btn-sm btn-info">Config</a>
								            </td>
								        </tr>
								        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								    </tbody>
								</table>
								<?php echo e($attributes->links('pagination')); ?>

		                        
		                     </div>

	                     </div>
	                 </div>
	             </div>



<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?>

<?php $__env->stopPush(); ?>
<?php echo $__env->make(general()->adminTheme.'.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/resources/views/admin/products/attributes/attributesAll.blade.php ENDPATH**/ ?>