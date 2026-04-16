<div class="row">
	<div class="form-group col-md-6">
		<select class="form-control form-control-sm attributesItemFilter" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['attributesItemFilter',$product->id])); ?>"
		>
			<option value="">Select Attribute</option>
			<?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
			<option value="<?php echo e($attri->id); ?>"><?php echo e($attri->name); ?> - 
			<?php if($attri->view==2): ?>
        	(Color)
        	<?php elseif($attri->view==3): ?>
        	(Image)
        	<?php else: ?>
        	(Text)
        	<?php endif; ?>
			</option>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		</select>
	</div>
	<div class="form-group col-md-6">
		<div class="input-group AttributeItems">
			
		</div>
	</div>
	<div class="form-group col-md-12">
		<label>Attributes</label>
		
		<div class="AttributeItemsList table-responsive">
			<?php echo $__env->make('admin.products.includes.attributeItemsList', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
		</div>

	</div>
	
</div><?php /**PATH /home/curtains/public_html/sub/resources/views/admin/products/includes/productsDataAttributes.blade.php ENDPATH**/ ?>