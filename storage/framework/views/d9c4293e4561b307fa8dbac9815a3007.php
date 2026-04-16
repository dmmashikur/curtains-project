 
<?php $__env->startSection('title'); ?>
<title><?php echo e(websiteTitle('Checkout')); ?></title>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('SEO'); ?>
<meta name="title" property="og:title" content="<?php echo e(websiteTitle('Checkout')); ?>" />
<meta name="description" property="og:description" content="<?php echo general()->meta_description; ?>" />
<meta name="keyword" property="og:keyword" content="<?php echo e(general()->meta_keyword); ?>" />
<meta name="image" property="og:image" content="<?php echo e(asset(general()->logo())); ?>" />
<meta name="url" property="og:url" content="<?php echo e(route('checkout')); ?>" />
<link rel="canonical" href="<?php echo e(route('checkout')); ?>">
<?php $__env->stopSection(); ?> 
<?php $__env->startPush('css'); ?>
<style>
.page-content {
    padding: 50px 0;
}
.order_review {
    padding: 20px;
    background-color: #cfd8d624;
}
.checkOut {
    padding: 30px;
    background-color: #ffff;
    box-shadow: 0px 0px 20px #eeee;
}
.checkOut .form-control {
    border-radius: 0;
    margin: 10px 0 20px;
}
.text-right {
    text-align: right !important;
    padding: 5px;
}
.btn.disabled, .btn:disabled, fieldset:disabled .btn {
    border: 1px solid #ccc;
}
.heading_s1 {
    margin-bottom: 10px;
}
.order_review button {
    background-color: #118ec9;
    border: none;
    display: inline-block;
    margin-top: 20px;
    color: #fff;
    font-weight: bold;
    padding: 8px 33px;
}
.order_review button:hover {
    background-color: #0a577c;
    color: #fff;
}
.checkOut .form-control:focus {
    box-shadow: none;
}
</style>

<script>
    window.dataLayer = window.dataLayer || [];
    dataLayer.push({
        event: "page_view",
        page_category: "page",
        page_title: "Check Out",
        page_url: "<?php echo e(route('checkout')); ?>"
    });
</script>

<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<section class="checkout-progress" style="margin-top: 100px">
        <div class="container">
            <div class="progress-steps">
                <div class="progress-step">
                    <div class="step-icon completed">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <span>Shopping Cart</span>
                </div>
                <div class="progress-line completed"></div>
                <div class="progress-step active">
                    <div class="step-icon active">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <span>Checkout</span>
                </div>
                <div class="progress-line"></div>
                <div class="progress-step">
                    <div class="step-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span>Order Complete</span>
                </div>
            </div>
        </div>
    </section>

<!-- START SECTION SHOP -->
<div class="page-content">
    <div class="container">
    <?php if(isset($carts)): ?>
    <?php if($carts->count() > 0): ?>
    
    
    <script>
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
    </script>
    
    
    <form class="checkout-form" action="<?php echo e(route('checkout')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="checkOut">
                    <div class="heading_s1">
                    <h4 class="">Billing Details</h4>
                </div>
                <div class="form-group mb-3">
                    <label>Name</label>
                    <input type="text" required class="form-control valuecheck" name="name" placeholder="Enter Your name *">
                </div>
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input class="form-control valuecheck" required type="text" name="email" placeholder="Email address *">
                </div>
                <div class="form-group mb-3">
                    <label>Phone</label>
                    <input class="form-control valuecheck" required type="text" name="mobile" placeholder="Phone *">
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <div class="custom_select">
                            <select name="district" id="district" class="form-control valuecheck" required>
                                <option value="">Select District*</option>
                                <?php $__currentLoopData = geoData(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($data->id); ?>" ><?php echo e($data->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <div class="custom_select">
                            <select name="city" id="city" class="form-control valuecheck" required>
                                <option value="">Select City*</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label>Address</label>
                    <input class="form-control valuecheck" required type="text" name="address" placeholder="Address line*">
                </div>
                <div class="heading_s1">
                    <h4>Additional information</h4>
                </div>
                <div class="form-group mb-0">
                    <textarea rows="5" class="form-control" name="note" placeholder="Order notes"></textarea>
                </div> 
                </div>
            </div>
            <div class="col-lg-5 mb-4 sticky-sidebar-wrapper">
                <div class="order_review">
                    <div class="heading_s1">
                        <h4 class="">Your Orders</h4>
                    </div>
                    <div class="orderSummryTable">
                        <?php echo $__env->make(welcomeTheme().'carts.includes.orderSummery', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                    <?php if($carts->sum('quantity') < 20): ?>
                    <div class="alert alert-warning" role="alert">
                      Minimum order: 20sq ft 
                    </div>
                    <?php else: ?>
                    <button type="submit" id="placeOrderBtn" onclick="beginCheckout()" class="btn btn-fill-out btn-block" disabled >Place Order</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </form>
    </div>
    <?php else: ?>
    <div class="cart_empty">
        <i class="linearicons-cart"></i>
        <h4>Empty Cart</h4>
        <a href="<?php echo e(route('index')); ?>" class="btn btn-fill-line rounded-0 view-cart">Shopping</a>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>
<!-- END SECTION SHOP -->


<?php $__env->stopSection(); ?> 

<?php $__env->startPush('js'); ?> 

<script>

    $(document).ready(function() {
      // Function to check if all input fields are filled
      function checkFields() {
        let allFilled = true;
        
        $('.valuecheck').each(function() {
          if ($(this).val() === '') {
            allFilled = false;
          }
        });
    
        // Enable or disable the button based on all fields being filled
        if (allFilled) {
          $('#placeOrderBtn').prop('disabled', false);
        } else {
          $('#placeOrderBtn').prop('disabled', true);
        }
      }
    
      // Check the fields on keyup event
      $('.valuecheck').on('keyup change', function() {
        checkFields();
      });
    
      // Initial check when the page loads
      checkFields();
    });

    $(document).ready(function(){
        
        $('.selectDateDelivery').change(function(date){
            var dateV =$(this).val();
            var lastDay =3;
            $( "#datepicker" ).datepicker({
            	minDate: +lastDay,
       			maxDate: "+30D"
            });
                
            if(dateV!=''){
                alert(dateV);
            }
                
        });
        
        $("#district").on("change", function(){
                var id = $(this).val();
              if(id==''){
               $('#city').empty().append('<option value="">No City</option>');
              }else{
                  var url = '<?php echo e(url("/checkout")); ?>?areaId='+id;
                  $.get(url,function(data){
                    $('#city').empty().append(data.geoData);
                    $('.orderSummryTable').empty().append(data.view);
                  });  
              }
        });
        
        $("#city").on("change", function(){
                var area = $('#district').val();
                var id = $(this).val();
              if(id=='' || area==''){
              //$('#city').empty().append('<option value="">No City</option>');
              }else{
                  var url = '<?php echo e(url("/checkout")); ?>?areaId='+area+'&cityId='+id;
                  $.get(url,function(data){
                    $('.orderSummryTable').empty().append(data.view);
                  });  
              }
        });
        
    });
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make(welcomeTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/resources/views/welcome/carts/checkout.blade.php ENDPATH**/ ?>