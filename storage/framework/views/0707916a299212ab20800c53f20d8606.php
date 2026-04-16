<header>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <div class="topbar-content">
                <div class="topbar-left">
                    <div class="topbar-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:info@glorywindltd.com" class="topbar-link"><?php echo e(general()->email); ?></a>
                    </div>
                    <div class="topbar-item">
                        <i class="fas fa-phone"></i>
                        <a href="tel:+8801841977280" class="topbar-link"><?php echo e(general()->mobile); ?></a>
                    </div>
                </div>
                <div class="topbar-right">
                    <a href="<?php echo e(general()->facebook_link); ?>" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo e(general()->twitter_link); ?>" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo e(general()->youtube_link); ?>" target="_blank" class="social-icon"><i class="fab fa-youtube"></i></a>
                    <a href="<?php echo e(general()->linkedin_link); ?>" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a href="<?php echo e(route('index')); ?>"><img src="<?php echo e(asset(general()->logo())); ?>" alt="<?php echo e(general()->title); ?>"></a>

            <div class="header-cart">
                <a href="/sub/carts" class="header-cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" ><?php if(isset($cartsCount)): ?><?php echo e($cartsCount); ?><?php endif; ?></span>
                </a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

           <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto">
        <?php if($menus = menu('Header Menus')): ?>
            <?php $__currentLoopData = $menus->subMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="nav-item <?php echo e($menu->subMenus->count() ? 'dropdown' : ''); ?>">
                    <a 
                        class="nav-link <?php echo e($menu->subMenus->count() ? 'dropdown-toggle' : ''); ?> <?php echo e(request()->is(ltrim($menu->menuLink(), '/')) ? 'active' : ''); ?>" 
                        href="<?php echo e(url($menu->menuLink())); ?>" 
                        <?php if($menu->subMenus->count()): ?> id="menuDropdown<?php echo e($loop->index); ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false" <?php endif; ?>
                    >
                        <?php echo e($menu->menuName()); ?>

                    </a>

                    <?php if($menu->subMenus->count()): ?>
                        <ul class="dropdown-menu" aria-labelledby="menuDropdown<?php echo e($loop->index); ?>">
                            <?php $__currentLoopData = $menu->subMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="<?php echo e($submenu->subMenus->count() ? 'dropdown-submenu' : ''); ?>">
                                    <a class="dropdown-item <?php echo e(request()->is(ltrim($submenu->menuLink(), '/')) ? 'active' : ''); ?>" href="<?php echo e(url($submenu->menuLink())); ?>">
                                        <?php echo e($submenu->menuName()); ?>

                                    </a>

                                    <?php if($submenu->subMenus->count()): ?>
                                        <ul class="dropdown-menu">
                                            <?php $__currentLoopData = $submenu->subMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subsubmenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li>
                                                    <a class="dropdown-item <?php echo e(request()->is(ltrim($subsubmenu->menuLink(), '/')) ? 'active' : ''); ?>" href="<?php echo e(url($subsubmenu->menuLink())); ?>">
                                                        <?php echo e($subsubmenu->menuName()); ?>

                                                    </a>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </ul>
</div>

        </div>
    </nav>
    </header>
<?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/layouts/header.blade.php ENDPATH**/ ?>