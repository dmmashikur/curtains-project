 <?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('General Setting')); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startPush('css'); ?>
<style type="text/css"></style>
<?php $__env->stopPush(); ?> <?php $__env->startSection('contents'); ?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">General Setting</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard </a></li>
                    <li class="breadcrumb-item active">General Setting</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
            <a class="btn btn-outline-primary reloadPage" href="javascript:void(0)">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>
    </div>
</div>

<div class="content-body">
    <!-- Basic Elements start -->
    <section class="basic-elements">
        <?php echo $__env->make('admin.alerts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                            <h4 class="card-title">General Setting</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="table-responsive">
                                            <form action="<?php echo e(route('admin.ecommerceSetting','general')); ?>" method="post">
                       				        <?php echo csrf_field(); ?>
                                            <table class="table table-borderless">
                                            <tr>
                                                <td style="min-width:220px;width: 220px;"></td>
                                                <td style="min-width:350px;"></td>
                                            </tr>
                                             <tr>
                                                 <td>Finance Currency</td>
                                                 <td style="padding: 3px;">
                                                     <div class="form-group">
                	                                     <div class="input-group">
                	                                     <input type="text" name="currency" value="<?php echo e(general()->currency); ?>" placeholder="Finanmce Currency" class="form-control-sm form-control <?php echo e($errors->has('currency')?'error':''); ?>" />
                	                                     <select class="form-control form-control-sm" name="currency_decimal">
                	                                     		<option value="0" <?php echo e(general()->currency_decimal==0?'selected':''); ?> >0 Decimal</option>
                	                                     		<option value="1" <?php echo e(general()->currency_decimal==1?'selected':''); ?> >0.0 Decimal</option>
                	                                     		<option value="2" <?php echo e(general()->currency_decimal==2?'selected':''); ?> >0.00 Decimal</option>
                	                                     </select>
                	                                     <select class="form-control form-control-sm" name="currency_position">
                	                                     		<option value="0" <?php echo e(general()->currency_position==0?'selected':''); ?> >Left Position</option>
                	                                     		<option value="1" <?php echo e(general()->currency_position==1?'selected':''); ?> >Right Position</option>
                	                                     </select>
                	                                     </div>
                	                                     <?php if($errors->has('currency')): ?>
												    	<p style="color: red;margin: 0;font-size: 10px;"><?php echo e($errors->first('currency')); ?></p>
												    	<?php endif; ?>
                	                                 </div>
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <th>Shipping Charge</th>
                                                 <td style="padding:3px;">
                                                    <div class="input-group">
                                                        <input type="number" class="form-control form-control-sm" name="inside_dhaka_shipping_charge" value="<?php echo e(general()->inside_dhaka_shipping_charge); ?>" placeholder="Inside Dhaka Shipping Charge">
                                                        <input type="number" class="form-control form-control-sm" name="outside_metro_charge" value="<?php echo e(general()->outside_metro_charge); ?>" placeholder="Outside Dhaka Metro Shipping Charge">
                                                        <input type="number" class="form-control form-control-sm" name="outside_dhaka_shipping_charge" value="<?php echo e(general()->outside_dhaka_shipping_charge); ?>" placeholder="OUtside Dhaka Shipping Charge">
                                                    </div>
                                                    <?php
                                                        $datas = general()->outside_metro_area;
                                                        $dataArray = array_filter(explode(',', $datas));
                                                    ?>
                                                    <?php if(count($dataArray) > 0): ?>
                                                    <div class="form-group" style="margin-top: 5px;">
                                                        <p style="margin:0;">Out Of Dhaka Metro City Charge : <?php echo e(general()->outside_metro_charge); ?></p>
                                                        <?php $__currentLoopData = $dataArray; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php if($city =geoData(4,null,$data)): ?>
                                                        <span style="display: inline-block;border: 1px solid #e9e7e7;border-radius: 3px;padding: 2px 7px;margin: 2px 0px;background: #e9e9e9;"><?php echo e($city->name); ?></span>
                                                        <?php endif; ?>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                    <?php endif; ?>
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <th style="white-space: normal;">Shipping Free Minimum Shopping (In Dhaka)</th>
                                                 <td style="padding:3px;">
                                                     <input type="number" class="form-control form-control-sm" name="minimum_shopping" value="<?php echo e(general()->minimum_shopping); ?>" placeholder="Enter Minimum">
                                                 </td>
                                            </tr>
                                             <tr>
                                                 <th style="white-space: normal;">All Product Discount (%)</th>
                                                 <td style="padding:3px;">
                                                     <input type="number" class="form-control form-control-sm" name="product_discount" value="<?php echo e(general()->product_discount); ?>" placeholder="Enter Discount">
                                                 </td>
                                            </tr>
                                             <tr>
                                                 <th>Tax (%)</th>
                                                 <td style="padding:3px;">
                                                     <div class="input-group">
                                                       <input type="number" class="form-control form-control-sm" name="tax" value="<?php echo e(general()->tax); ?>" placeholder="Enter Tax">
                                                       <select class="form-control form-control-sm" name="tax_status">
                                                           <option value="1" <?php echo e(general()->tax_status==1?'selected':''); ?>>Tax applicable</option>
                                                           <option value="0" <?php echo e(general()->tax_status==0?'selected':''); ?>>No Tax</option>
                                                       </select>
                                                     </div>
                                                    
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <th>Action</th>
                                                 <td style="padding:3px;">
                                                    <button type="submit" class="btn btn-info" style="padding:5px 10px;">Update</button>
                                                 </td>
                                             </tr>
                                         </table>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>


    </section>
    <!-- Basic Inputs end -->
</div>

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?>

<script>

          

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make(adminTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/resources/views/admin/ecommerce-setting/settings.blade.php ENDPATH**/ ?>