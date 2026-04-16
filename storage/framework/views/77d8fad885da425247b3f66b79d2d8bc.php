<?php if(isset($carts)): ?>
<?php if($carts->count() > 0): ?>

<script>
    function beginCheckout(){
        window.dataLayer = window.dataLayer || [];
        dataLayer.push({
            event: "begin_checkout",
            ecommerce: {
                currency: "<?php echo e(general()->currency); ?>",
                value: <?php echo e(round($cartTotalPrice)); ?>,
                shipping: <?php echo e(round($shippingCharge ?? 0)); ?>,
                discount: <?php echo e(round($couponDisc ?? 0)); ?>,
                items: [
                    <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    {
                        <?php if($product =$item->product): ?>
                        item_id: "<?php echo e($item->id); ?>",
                        item_name: "<?php echo e($product->name); ?>",
                        item_category: "<?php echo implode(' - ', $product->productCategories->pluck('name')->toArray()); ?>",
                        item_brand: "<?php echo e($product->brand ? $product->brand->name : ''); ?>",
                        price: "<?php echo e($product->offerPrice()); ?>",
                        quantity: "<?php echo e($item->quantity); ?>",
                    
                        <?php endif; ?>
                    }<?php if(!$loop->last): ?>,<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ]
            }
        });
    }
</script>


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="width:100%;text-align: center;">
           Place Order Cash on Delivery
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p style="font-size:22px;text-align:center;">
            Billing Details
        </p>
        <form action="<?php echo e(route('checkout')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <div class="">
            <div class="row">
                <label for="staticEmail" class="col-md-12 col-12 col-form-label">
                    Your name
                </label>
                <div class="col-md-12 col-12">
                    <div class="input-group mb-3">
                      <span class="input-group-text" id="basic-addon1">
                          <i class="fa fa-user"></i>
                      </span>
                      <input type="text" class="form-control" 
                      
                      value="<?php echo e(optional(Auth::user())->name ?? ''); ?>"
                      
                      name="name" 
                      required=""
                      placeholder="Your name"
                      >
                    </div>
                </div>
            </div>
            <div class="row">
                <label for="staticEmail" class="col-md-12 col-12 col-form-label">
                    Your Mobile
                </label>
                <div class="col-md-12 col-12">
                    <div class="input-group mb-3">
                      <span class="input-group-text" id="basic-addon1">
                          <i class="fa fa-phone"></i>
                      </span>
                      <input type="text" class="form-control" 
                      value="<?php echo e(optional(Auth::user())->mobile ?? ''); ?>" 
                      name="mobile" 
                      required=""
                      placeholder="Mobile number"
                      >
                    </div>
                </div>
            </div>
            <div class="row">
                <label for="staticEmail" class="col-md-12 col-12 col-form-label" >
                    District/City
                </label>
                <div class="col-md-12 col-12">
                    <div class="input-group mb-3">
                      <span class="input-group-text" id="basic-addon1">
                          <i class="fa fa-map"></i>
                      </span>
                      <select class="form-control" name="district" id="district2" required>
                            <option value="">Select District</option>
                            <?php $__currentLoopData = geoData(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($data->id); ?>" ><?php echo e($data->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </select>
                      <select class="form-control" name="city" id="city2" required>
                          <option value="">Select City</option>
                      </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <label for="staticEmail" class="col-md-12 col-12 col-form-label">
                    Address
                </label>
                <div class="col-md-12 col-12">
                    <div class="input-group mb-3">
                      <span class="input-group-text">
                          <i class="fa fa-map"></i>
                      </span>
                      <input type="text" class="form-control"  name="address" 
                      value="<?php echo e(optional(Auth::user())->address_line1 ?? ''); ?>"
                      required=""
                      placeholder="Address"
                      >
                    </div>
                    <input type="hidden" name="payment_option" value="handCash">
                </div>
            </div>
            <div class="row">
                <label for="staticEmail" class="col-md-12 col-12 col-form-label">
                    Order Note
                </label>
                <div class="col-md-12 col-12">
                    <div class="input-group mb-3">
                      <span class="input-group-text">
                          <i class="fa fa-edit"></i>
                      </span>
                      <input type="text" class="form-control"  name="note" 
                      value=""
                      placeholder="Order Note"
                      >
                    </div>
                </div>
            </div>
        </div>
        <div class="discountApply" style="margin-bottom:10px;">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Enter Coupon Code">
                <span class="apply" style="background: #F44336;padding: 10px 20px;color: white;cursor: pointer;">Apply</span>
            </div>
            <span class="couponErro"></span>
        </div>
        <h5 style="margin-bottom:10px;">
            Cart Item
        </h5>
        
        <div class="cartItemsList">
            <ul>
                <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <?php if($product=$cart->product): ?>
                    <div style="position:relative;">
                        <img src="<?php echo e(asset($product->image())); ?>" alt="<?php echo e($product->name); ?>">
                        <span style="position: absolute;width: 22px;height: 22px;background: #666;top: -10px;right: -10px;border-radius: 100%;text-align: center;color: white;font-size: 12px;display: flex;justify-content: center;align-items: center;"><?php echo e($cart->quantity); ?></span>
                    </div>
                    <span class="title"><?php echo e($product->name); ?></span>
                    <?php endif; ?>
                    <span class="price"><?php echo e(priceFullFormat($cart->subtotal())); ?></span>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </ul>
        </div>
        <br>
        <?php
        $isDhaka='yes';
        ?>
        <div class="cartItemsTotal">
            <?php echo $__env->make(general()->theme.'.carts.includes.orderSummery2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div style="text-align:center;">

        <button class="btn orderModal" type="submit" >
           <i class="fa fa-shopping-cart"></i>
           Submit Your Order Confirm
       </button>
        
            <?php echo $__env->make(general()->theme.'.layouts.banglaNote', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        
        </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<?php endif; ?><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/layouts/checkoutModal.blade.php ENDPATH**/ ?>