<ul class="nav nav-tabs mb-6" role="tablist" style="padding: 0 15px;">
    <?php if(Auth::user()->admin): ?>
    <li class="link-item">
        <a href="<?php echo e(route('admin.dashboard')); ?>">Admin Dashboard</a>
    </li>
    <?php endif; ?>
    <li class="link-item">
        <a href="<?php echo e(route('customer.dashboard')); ?>" class="<?php echo e(Request::is('customer/dashboard')? 'active' : ''); ?>">Dashboard</a>
    </li>
    <li class="link-item">
        <a href="<?php echo e(route('customer.myOrders')); ?>" class="<?php echo e(Request::is('customer/orders*')? 'active' : ''); ?>">Orders</a>
    </li>
    <li class="link-item">
        <a href="<?php echo e(route('customer.profile')); ?>" class="<?php echo e(Request::is('customer/profile*')? 'active' : ''); ?>">Account details</a>
    </li>
    <li class="link-item">
        <a href="<?php echo e(route('myWishlist')); ?>">Wishlist</a>
    </li>
    <li class="link-item">
        <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
            <?php echo csrf_field(); ?>
        </form>
    </li>
</ul><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome//customer/includes/sidebar.blade.php ENDPATH**/ ?>