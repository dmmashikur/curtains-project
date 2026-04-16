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
<style type="text/css">
.page-header {
    padding: 10px 0 !important;
    text-align: center;
    background: #2ca9dc !important;
}
    .invoice-inner {
        padding: 10px 20px;
        box-shadow: 0 0 20px #eee;
        margin-bottom: 20px;
    }

    .invoice-header {
        padding: 20px 0px 35px;
    }

    .invoice-header img {
        width: 100%;
    }

    .invoice-header h6 {
        margin-top: 15px !important;
    }

    .invoice-header h6, p {
        margin: 5px 0;
        line-height: 15px;
        font-size: 12px;
    }

    .invoice-inner h2 {
        margin: 10px 0px;
        font-size: 41px;
        letter-spacing: 3px;
        color: #00549e;
    }

    .ordrinfotable {
        padding: 10px 12px;
        border: 1px solid #ccc;
    }

    table.tableOrderinfo.table {
        margin: 0;
        padding: 0;
    }

    .tableOrderinfo td {
        padding: 0;
        font-size: 13px;
        line-height: 17px;
        border: none;
    }

    .mainTable {
        margin: 30px 0;
    }

    .mainproducttable {
        margin: 0;
        padding: 0;
        width: 100%;
    }

    .mainproducttable td {
        padding: 5px 7px;
        font-size: 12px;
        border: 1px solid #ccc;
    }

    tr.headerTable td {
        font-size: 13px;
        padding: 7px;
    }

    .boxFrozen {
        border: 1px solid #ccc;
        text-align: center;
        margin-bottom: 6px;
        border-bottom: 0px solid #ccc;
    }

    .boxFrozen h3 {
        padding: 5px;
        color: #fff;
        margin: 0;
        background-color: #ff1414;
        font-size: 16px;
    }

    .boxFrozen p {
        font-size: 16px;
        padding: 5px 0px;
        border-bottom: 1px solid #ccc;
    }

    .footerInvoice {
        margin-top: 100px;
    }

    @media print {
        tr.headerTable td {
            border-color: red;
        }
    }

    @media only screen and (max-width: 567px) {
        .invoice-inner {
            padding: 10px;
            margin: 10px 0px;
        }
        .invoiceContainer {
            padding: 0;
        }
    }
</style>

<script>

   <?php if($purchases): ?>
    window.dataLayer = window.dataLayer || [];
        dataLayer.push({
            event: "purchase",
            ecommerce: {
                currency: "<?php echo e(general()->currency); ?>",
                value: <?php echo e(round($order->grand_total)); ?>,
                vat: <?php echo e(round($order->tax ?? 0)); ?>,
                shipping: <?php echo e(round($order->shipping_charge ?? 0)); ?>,
                discount: <?php echo e(round($order->coupon_discount ?? 0)); ?>,
                items: [
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    {
                        <?php if($product =$item->product): ?>
                        item_id: "<?php echo e($product->id); ?>",
                        item_name: "<?php echo e($product->name); ?>",
                        item_category: "<?php echo implode(' - ', $product->productCategories->pluck('name')->toArray()); ?>",
                        item_brand: "<?php echo e($product->brand ? $product->brand->name : ''); ?>",
                        price: "<?php echo e(round($item->price)); ?>",
                        quantity: "<?php echo e($item->quantity); ?>",
                    
                        <?php endif; ?>
                    }<?php if(!$loop->last): ?>,<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ]
            },
            customer: {
            name: "<?php echo e($order->name); ?>",
            email: "<?php echo e($order->email); ?>",
            mobile: "<?php echo e($order->mobile); ?>",
            address: {
                street: "<?php echo e($order->address); ?>",
                city: "<?php echo e($order->cityN?$order->cityN->name:''); ?>",
                state: "<?php echo e($order->districtN?$order->districtN->name:''); ?>",
                postal_code: "<?php echo e($order->postal_code); ?>",
                country: "Bangladesh",
            }
        }
    });
    <?php endif; ?>

</script>
<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<!-- Start of Page Header -->
<div class="page-header">
    <div class="overlayPageHeaderNew">
        <div class="container">
            <h1 class="page-title mb-0">My Invoice </h1>
        </div>
    </div>
</div>
<!-- End of Page Header -->

<div class="main-home-page">
    <div class="container">
        <div class="cart-page">
            <div class="Invoice-table">
                <div class="row" style="margin: 0;">
                    <div class="col-lg-2"></div>
                    <div class="col-lg-8" style="padding: 0;">
                        <p style="text-align: center;">
                            <span id="PrintAction" style="margin: 5px; display: inline-block; background: red; padding: 5px 10px; border-radius: 5px; cursor: pointer;">Print</span>
                        </p>
                        <div class="invoicePage PrintAreaContact">
                            <style>
                                @media print {
                                    .invoice-inner{
                                        background-color: #fff;
                                        padding: 30px ;
                                        margin: 30px 0;
                                        height: 100%;
                                    }
                                    .invoice-header{
                                        margin-bottom: 25px;
                                    }
                                    .invoice-header h6,
                                    p {
                                        margin: 0;
                                        line-height: 15px;
                                        font-size: 12px;
                                        color: black;
                                    }
                                    
                                    .mainTable{
                                        margin: 20px 0 100px;
                                    }
                                    
                                    .invoice-header h6, p {
                                        margin: 5px 0!important;
                                    }
                                    
                                    .mainproducttable td {
                                        border: 1px solid #c1c1c1;
                                        padding: 5px;
                                    }
                                    
                                    .invoice-header img {
                                        border-radius: 5px !important;
                                    }
                                    
                                    .invoice-inner h2 {
                                        color: #000!important;
                                        margin-top: 15px!important;
                                    }
                                    
                                    .tableOrderinfo td, tr{
                                        color: #000!important;
                                    }
                                }
                            </style>
                            <div class="container invoiceContainer">
                                <div class="invoice-inner">
                                    <div class="invoice-header">
                                        <div class="row">
                                            <div class="col-4">
                                                <img src="<?php echo e(asset(general()->logo())); ?>" />
                                            </div>
                                            <div class="col-1"></div>
                                            <div class="col-7" style="text-align: end;">
                                                <h6>CONTACT INFORMATION:</h6>
                                                <p><?php echo e(general()->address_one); ?></p>
                                                <p><?php echo e(general()->mobile); ?></p>
                                                <p><?php echo e(general()->website); ?></p>
                                                <p><?php echo e(general()->email); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="border: 2px solid #00549e; margin: 0;" />
                                    <h2 class="headTi">INVOICE</h2>
                                    <div class="orderInfo">
                                        <div class="row">
                                            <div class="col-7 mt-3">
                                                <p>Order From:</p>
                                                <p><b>Name:</b> <?php echo e($order->name); ?></p>
                                                <p><b>Mobile:</b> <?php echo e($order->mobile); ?></p>
                                                <p><b>Email:</b> <?php echo e($order->email); ?></p>
                                                <p><b>Shipping:</b> <?php echo e($order->fullAddress()); ?></p>
                                            </div>
                                            <div class="col-5">
                                                <div class="ordrinfotable">
                                                    <table class="tableOrderinfo table">
                                                        <thead>
                                                            <tr>
                                                                <td style="width: 40%;">Invoice Number</td>
                                                                <td>: <?php echo e($order->invoice); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 40%;">Invoice Date</td>
                                                                <td>: <?php echo e($order->created_at->format('d-m-Y h:i A')); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 40%;">Order Status</td>
                                                                <td>: <?php echo e(ucfirst($order->order_status)); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 40%;">Payment Method</td>
                                                                <td>: <?php echo e(ucfirst($order->payment_method)); ?></td>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <div class="mainTable">
                                            <table class="table mainproducttable">
                                                <thead>
                                                    <tr class="headerTable">
                                                        <td style="width: 60%;">Product Name & Description</td>
                                                        <td style="width: 15%; text-align: center;">Quantity</td>
                                                        <td style="width: 10%; text-align: center;">Unit Price</td>
                                                        <td style="width: 15%; text-align: center;">Total Price</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><?php echo e($item->product_name); ?>  <?php if($item->size): ?>
                                                            <b>Size:</b> <?php echo e($item->size); ?>

                                                            <?php endif; ?>
                                                            <?php if($item->color): ?>
                                                            <b>Color:</b> <?php echo e($item->color); ?>

                                                            <?php endif; ?>
                                                        </td>
                                                        <td style="text-align: center;"><?php echo e($item->quantity); ?></td>
                                                        <td style="text-align: center;"><?php echo e(priceFormat($item->price)); ?></td>
                                                        <td style="text-align: center;"><?php echo e(priceFormat($item->final_price)); ?></td>
                                                    </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                    <tr>
                                                        <td colspan="3" style="text-align: end;">Subtotal</td>
                                                        <td style="text-align: center;"><?php echo e(priceFormat($order->total_price)); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="text-align: end;">VAT</td>
                                                        <td style="text-align: center;"><?php echo e(priceFormat($order->tax)); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="text-align: end;">Discount</td>
                                                        <td style="text-align: center;"><?php echo e(priceFormat($order->coupon_discount)); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="text-align: end;">Shipping
                                                        <?php if($order->isDhaka()=='no'): ?>
                                                        <span style="color: #c1bcbc;">
                                                            (Cocksheet + courier)
                                                        </span>
                                                        <?php endif; ?>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <?php if($order->shipping_charge>0): ?> <?php echo e(priceFormat($order->shipping_charge)); ?> <?php else: ?> Free Shipping <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="text-align: end;">Grand Total</td>
                                                        <td style="text-align: center;"><?php echo e(priceFormat($order->grand_total)); ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="frozenTable">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <p>Note: <?php echo e($order->note); ?></p>
                                            </div>
                                            <div class="col-md-7">
                                                <?php if($order->payment_status=='paid'): ?>
                                                <div class="paidsStatus" style="text-align: center;">
                                                    <img src="<?php echo e(asset('public/medies/paid.png')); ?>" style="max-width: 120px;" />
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="footerInvoice">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p>Thank you for shopping from <?php echo e(general()->title); ?></p>
                                            </div>
                                            <div class="col-md-6" style="text-align: end;">
                                                ------------------------
                                                <p>Authorised Sign</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.2/jQuery.print.min.js"></script>
    <script src="<?php echo e(asset('public/admin/app-assets/js/printThis.js')); ?>"></script>

    <script type="text/javascript">
        $("#PrintAction").on("click", function () {
            $(".PrintAreaContact").printThis();
        });
    </script>

    <?php $__env->stopPush(); ?>
</div>
<?php echo $__env->make(general()->theme.'.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/carts/cartInvoice.blade.php ENDPATH**/ ?>