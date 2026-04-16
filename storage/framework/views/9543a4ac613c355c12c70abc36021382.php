<div class="latestBlogGrid">
    <div class="blogImg">
        <img src="<?php echo e(asset($post->image())); ?>" alt="healthbox" />
    </div>
    <div class="blogContent">
        <ul>
            
            
        </ul>
        <h5><?php echo e(Str::limit($post->name,25)); ?></h5>
        <p>
            <?php echo e(Str::limit($post->short_description,150)); ?>

        </p>
        <a href="<?php echo e(route('blogView',$post->slug?:'no-title')); ?>">
            Read More
            <i class="fa fa-angle-double-right" aria-hidden="true"></i>
        </a>
    </div>
</div><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/blogs/includes/blogGrid.blade.php ENDPATH**/ ?>