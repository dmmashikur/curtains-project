<table class="table table-bordered areaChargeTable" style="margin:0;">
	<tr>
		<td style="width: 200px;min-width: 200px;">Title</td>
		<td style="width: 200px;min-width: 200px;">Value</td>
		<td style="min-width: 100px;width: 100px;">Action</td>
	</tr>
	<tbody class="sortable">
	<?php $__currentLoopData = $product->extraAttribute; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $extraAttri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
	<tr>
		<th style="cursor: all-scroll;">
		<?php echo e($extraAttri->name); ?>

		<input type="hidden" name="extraAttributeSerial[]" value="<?php echo e($extraAttri->id); ?>">
		</th>
		<td><?php echo e($extraAttri->content); ?></td>
		<td><a href="javascript:void(0)" 
			data-id="<?php echo e($extraAttri->id); ?>"
			data-url="<?php echo e(route('admin.productsUpdateAjax',['extraAttributeDelete',$product->id])); ?>" 
			class="btn-sm btn btn-danger extraAttributeDelete"
			><i class="fa fa-trash"></i></a></td>
	</tr>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	</tbody>
</table><?php /**PATH /home/curtains/public_html/sub/resources/views/admin/products/includes/extraAttributeList.blade.php ENDPATH**/ ?>