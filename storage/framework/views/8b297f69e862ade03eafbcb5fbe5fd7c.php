<div class="row">
	<div class="form-group col-md-6">
		<label>Minimum Order Quantity (MOQ)</label>
		<input type="number" name="min_order_quantity" 
		value="<?php echo e($product->min_order_quantity?$product->min_order_quantity:old('min_order_quantity')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['min_order_quantity',$product->id])); ?>" 
		class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('min_order_quantity')?'error':''); ?>" 
		placeholder="Default 1">
		<?php if($errors->has('min_order_quantity')): ?>
        <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('min_order_quantity')); ?></p>
        <?php endif; ?>
	</div>
	<div class="form-group col-md-6">
		<label>Maximum Order Quantity (MaxOQ)</label>
		<input type="number" name="max_order_quantity" 
		value="<?php echo e($product->max_order_quantity?$product->max_order_quantity:old('max_order_quantity')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['max_order_quantity',$product->id])); ?>" 
		class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('max_order_quantity')?'error':''); ?>" 
		placeholder="Stock Limit">
	</div>
</div>
<div class="row">
	<div class="form-group col-md-4">
		<label>Weight</label>
		<div class="input-group">
			
			<input type="text" name="weight_unit" 
			value="<?php echo e($product->weight_unit?$product->weight_unit:old('weight_unit')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_unit',$product->id])); ?>" 
		    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_unit')?'error':''); ?>"
			placeholder="Unit (kg)">
			
			
			
			<input type="number" name="weight_amount" 
			value="<?php echo e($product->weight_amount?$product->weight_amount:old('weight_amount')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_amount',$product->id])); ?>" 
		    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_amount')?'error':''); ?>"
			placeholder="Weight">
		</div>
	</div>
	<div class="form-group col-md-8">
		<label>Dimensions (cm)</label>
		<div class="input-group">
			<input type="text" name="dimensions_unit" 
			value="<?php echo e($product->dimensions_unit?$product->dimensions_unit:old('dimensions_unit')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['dimensions_unit',$product->id])); ?>" 
		    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('dimensions_unit')?'error':''); ?>"
			 placeholder="Unit (cm)">
			<input type="number" name="dimensions_length" 
			value="<?php echo e($product->dimensions_length?$product->dimensions_length:old('dimensions_length')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['dimensions_length',$product->id])); ?>" 
		    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('dimensions_length')?'error':''); ?>"
			placeholder="Length">
			<input type="number" name="dimensions_width" 
			value="<?php echo e($product->dimensions_width?$product->dimensions_width:old('dimensions_width')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['dimensions_width',$product->id])); ?>" 
		    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('dimensions_width')?'error':''); ?>"
			placeholder="Width">
			<input type="number" name="dimensions_height" 
			value="<?php echo e($product->dimensions_height?$product->dimensions_height:old('dimensions_height')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['dimensions_height',$product->id])); ?>" 
		    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('dimensions_height')?'error':''); ?>"
			placeholder="Height">
		</div>
	</div>
</div>

<?php /**PATH /home/curtains/public_html/sub/resources/views/admin/products/includes/productsDataShipping.blade.php ENDPATH**/ ?>