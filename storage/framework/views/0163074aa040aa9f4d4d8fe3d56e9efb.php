<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="shortcut icon" href="<?php echo e(asset(general()->favicon())); ?>" />
        <title>Order Invoice Mail Form <?php echo e(general()->title); ?></title>
        <link rel="preconnect" href="https://fonts.gstatic.com" />
        <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300&display=swap" rel="stylesheet" />

        <style>
            body {
                margin: 0;
                background: #f1f1f1;
            }
            table {
                font-family: arial, sans-serif;
                border-collapse: collapse;
                width: 100%;
            }

            td,
            th {
                border: 1px solid #dddddd;
                text-align: left;
                font-size: 14px;
                padding: 8px;
            }

            @media only screen and (max-width: 600px) {
            }
        </style>
    </head>
    <body>
        <div style="margin: 25px auto; width: 80%; min-width: 600px; overflow: auto; padding: 15px; background: #fff;">
            <center>
                <img src="<?php echo e(URL::asset(general()->logo())); ?>" style="max-width: 200px;" />
                <h2 style="margin: 0;"><?php echo e($datas['order']->name); ?></h2>
                <p style="margin: 0;">Welcome To <?php echo e(general()->title); ?> !</p>
            </center>

            <div style="background: #f1f1f1; padding: 10px; margin: 10px 0;">
                <p style="margin: 0; border-bottom: 1px solid #c6c6c6; padding: 5px 0;">ORDER DETAILS</p>
                <p style="margin: 0;"><strong>Invoice:</strong> #<?php echo e($datas['order']->invoice); ?></p>
                <p style="margin: 0;"><strong>Name:</strong> <?php echo e($datas['order']->name); ?></p>
                <p style="margin: 0;"><strong>Email:</strong> <?php echo e($datas['order']->email); ?></p>
                <p style="margin: 0;"><strong>Date:</strong> <?php echo e($datas['order']->created_at->format('d-m-Y h:i A')); ?></p>
                <br />
                <table class="table" style="background: white;">
                    <thead>
                        <tr>
                            <th>Product Name & Description</th>
                            <th>Price</th>
                            <th>Sq ft</th>
                            <th>Discount</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $datas['order']->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <?php echo $item->product_name; ?>

                            </td>
                            <td style="text-align: center;"><?php echo e(priceFullFormat($item->price)); ?></td>
                            <td style="text-align: center;"><?php echo e($item->quantity); ?></td>
                            <td style="text-align: center;"><?php echo e(priceFullFormat($item->total_coupon_discount)); ?></td>
                            <td style="text-align: center;"><?php echo e(priceFullFormat($item->final_price)); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td colspan="4" style="text-align: end;">Subtotal</td>
                            <td style="text-align: center;"><?php echo e(priceFullFormat($datas['order']->total_price)); ?></td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align: end;">Total Discount</td>
                            <td style="text-align: center;"><?php echo e(priceFullFormat($datas['order']->coupon_discount + $datas['order']->items->sum('total_coupon_discount'))); ?></td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align: end;">Shipping charge</td>
                            <td style="text-align: center;"><?php if($datas['order']->shipping_charge>0): ?> <?php echo e(priceFormat($datas['order']->shipping_charge)); ?> <?php else: ?> Free Shipping <?php endif; ?></td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align: end;">Grand Total</td>
                            <td style="text-align: center;"><?php echo e(priceFullFormat($datas['order']->grand_total)); ?></td>
                        </tr>
                        
                    </tbody>
                </table>
                <br />
            </div>

            <div style="background: #f1f1f1; padding: 10px; margin: 10px 0;">
                <p style="margin: 0; border-bottom: 1px solid #c6c6c6; padding: 5px 0;">CONTACT US</p>
                <p>
                    <?php echo general()->address_one; ?> <br />
                    <strong>Email: </strong><?php echo e(general()->email); ?><br />
                    <strong>Mob: </strong><?php echo e(general()->mobile); ?><br />
                    <a href="<?php echo e(general()->website); ?>" target="_blank"><?php echo e(general()->website); ?></a>
                </p>
            </div>
        </div>
    </body>
</html>
<?php /**PATH /home/curtains/public_html/resources/views/mails/InvoiceMail.blade.php ENDPATH**/ ?>