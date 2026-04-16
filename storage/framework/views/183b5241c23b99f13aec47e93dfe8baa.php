


<?php if($slider =slider('Front Page Slider')): ?>

<!-- Hero Slider -->
    <section style="padding: 20px 0;">
        <div class="">
            <div id="heroSlider" class="carousel slide hero-slider" data-bs-ride="carousel" style="border-radius: 10px; overflow: hidden;">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    	<?php $__currentLoopData = $slider->subSliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="carousel-item <?php echo e($i==0?'active':''); ?>">
                            <img src="<?php echo e(asset($slider->image())); ?>" alt="Slide 1">
                            <div class="carousel-caption">
                                 <?php if($slider->name): ?>  
                                  <h1><?php echo $slider->name; ?></h1>
                                  <?php endif; ?>
                               
                                 <?php if($slider->description): ?>
                                  <p><?php echo $slider->description; ?></p>
                                  <?php endif; ?>
                                  
                                   <?php if($slider->seo_title && $slider->seo_description): ?>
                                      <a href="<?php echo e($slider->seo_description); ?>" class="btn btn-primary me-2"><?php echo $slider->seo_title; ?></a>
                                   <?php endif; ?>
                            </div>
                        </div>
                 
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>
    <?php endif; ?>
<?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/layouts/slider.blade.php ENDPATH**/ ?>