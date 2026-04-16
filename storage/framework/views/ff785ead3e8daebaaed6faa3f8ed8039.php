<div class="row">
	<div class="form-group col-md-4">
		<label>Regular Price</label>
		<input type="number" name="regular_price" 
		value="<?php echo e($product->regular_price?$product->regular_price:old('regular_price')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['regular_price',$product->id])); ?>" 
		class="form-control productDataAjaxUpdate form-control-sm priceUpdate regular_price <?php echo e($errors->has('regular_price')?'error':''); ?>"
		 placeholder="Enter Price">
		<?php if($errors->has('regular_price')): ?>
        <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('regular_price')); ?></p>
        <?php endif; ?>
	</div>
	<div class="form-group col-md-4">
		<label>Discount (optional)</label>
		<div class="input-group">
			<select class="form-control productDataAjaxUpdate form-control-sm discounttype priceUpdate <?php echo e($errors->has('discount_type')?'error':''); ?>"
			data-url="<?php echo e(route('admin.productsUpdateAjax',['discount_type',$product->id])); ?>" 
			 name="discount_type">
				<option value="percent" <?php echo e($product->discount_type=='percent'?'selected':''); ?>>Percent (%)</option>
				<option value="flat" <?php echo e($product->discount_type=='flat'?'selected':''); ?>>Flat (Currency)</option>
			</select>
			<input type="number" name="discount" 
			value="<?php echo e($product->discount?$product->discount:old('discount')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['discount',$product->id])); ?>" 
			class="form-control productDataAjaxUpdate form-control-sm discount priceUpdate <?php echo e($errors->has('discount')?'error':''); ?>" placeholder="Dicount">
		</div>
		<?php if($errors->has('discount_type')): ?>
        <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('discount_type')); ?></p>
        <?php endif; ?>
        <?php if($errors->has('discount')): ?>
        <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('discount')); ?></p>
        <?php endif; ?>
	</div>
	<div class="form-group col-md-4">
		<label>Final Price</label>
		<input type="number" readonly="" 
		value="<?php echo e($product->final_price?$product->final_price:old('final_price')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['final_price',$product->id])); ?>" 
		class="form-control productDataAjaxUpdate form-control-sm final_price" placeholder="0.00">
	</div>
</div>

<div class="row">
	<div class="form-group col-md-4">
		<label>Stock Quantity</label>
		<input  type="number" name="quantity" 
		value="<?php echo e($product->quantity?$product->quantity:old('quantity')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['quantity',$product->id])); ?>" 
		class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('quantity')?'error':''); ?>" 
		placeholder="(Stock Out)">
		<?php if($errors->has('quantity')): ?>
        <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('quantity')); ?></p>
        <?php endif; ?>
	</div>
	<div class="form-group col-md-4">
		<label>Stock Out Limit</label>
		<input type="number" name="stock_out_limit" 
		value="<?php echo e($product->stock_out_limit?$product->stock_out_limit:old('stock_out_limit')); ?>"
		data-url="<?php echo e(route('admin.productsUpdateAjax',['stock_out_limit',$product->id])); ?>"  
		class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('stock_out_limit')?'error':''); ?>" 
		placeholder="Stock Out 0">
		<?php if($errors->has('stock_out_limit')): ?>
        <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('stock_out_limit')); ?></p>
        <?php endif; ?>
	</div>
	<div class="form-group col-md-4">
		<label>Stock Status</label>
		<select class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('stock_status')?'error':''); ?>"
		value="<?php echo e($product->stock_status?$product->stock_status:old('stock_status')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['stock_status',$product->id])); ?>"
		>
		    <option value="1" <?php echo e($product->stock_status==1?'selected':''); ?>>Stock In</option>
            <option value="0" <?php echo e($product->stock_status==0?'selected':''); ?>>Out Of Stock</option>
		</select>
		<?php if($errors->has('stock_status')): ?>
        <p style="color: red; margin: 0; font-size: 10px;"><?php echo e($errors->first('stock_status')); ?></p>
        <?php endif; ?>
	</div>
	<div class="form-group col-md-4">
		<label>Weight Unit</label>
		<div class="input-group">
			<!--<input type="text" name="weight_unit" -->
			<!--value="<?php echo e($product->weight_unit?$product->weight_unit:old('weight_unit')); ?>" -->
			<!--data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_unit',$product->id])); ?>" -->
		 <!--   class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_unit')?'error':''); ?>"-->
			<!--placeholder="Unit (kg)">-->
			<select 
			name="weight_unit"
			class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_unit')?'error':''); ?>"
			data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_unit',$product->id])); ?>"
			>
			    <option value="">Select Unit</option>
			    <option value="kg" <?php echo e($product->weight_unit=='Square feet'?'selected':''); ?>>Square feet</option>
			</select>
			<input type="number" name="weight_amount" 
			value="<?php echo e($product->weight_amount?$product->weight_amount:old('weight_amount')); ?>" 
			data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_amount',$product->id])); ?>" 
		    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_amount')?'error':''); ?>"
			placeholder="Weight">
		</div>
	</div>
	<div class="form-group col-md-4">
		<label>Weight Per Pices</label>
		<input type="text" name="weight_per_pices" 
		value="<?php echo e($product->weight_per_pices?$product->weight_per_pices:old('weight_per_pices')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_per_pices',$product->id])); ?>" 
	    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_per_pices')?'error':''); ?>"
			placeholder="weight per pices">

	</div>

	<!--<div class="form-group col-md-4">-->
	<!--	<label>Weight KG Per/Quantity</label>-->
	<!--	<input type="number" name="weight_per_quantity" -->
	<!--	value="<?php echo e($product->weight_per_quantity?$product->weight_per_quantity:old('weight_per_quantity')); ?>" -->
	<!--	data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_per_quantity',$product->id])); ?>" -->
	<!--    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_per_quantity')?'error':''); ?>"-->
	<!--		placeholder="weight kg per Quantity">-->
	<!--</div>-->
	<div class="form-group col-md-4">
		<label>Ice KG Per/Quantity</label>
		<input type="number" name="weight_per_ices" 
		value="<?php echo e($product->weight_per_ices?$product->weight_per_ices:old('weight_per_ices')); ?>" 
		data-url="<?php echo e(route('admin.productsUpdateAjax',['weight_per_ices',$product->id])); ?>" 
	    class="form-control productDataAjaxUpdate form-control-sm <?php echo e($errors->has('weight_per_ices')?'error':''); ?>"
			placeholder="weight per Ice KG">

	</div>
</div>

<?php /**PATH /home/curtains/public_html/sub/resources/views/admin/products/includes/productsDataGeneral.blade.php ENDPATH**/ ?>