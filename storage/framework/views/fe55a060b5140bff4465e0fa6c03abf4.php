 <?php $__env->startSection('title'); ?>
<title><?php echo e($page->seo_title?:websiteTitle($page->name)); ?></title>
<?php $__env->stopSection(); ?> <?php $__env->startSection('SEO'); ?>
<meta name="title" property="og:title" content="<?php echo e($page->seo_title?:websiteTitle($page->name)); ?>" />
<meta name="description" property="og:description" content="<?php echo $page->seo_description?:general()->meta_description; ?>" />
<meta name="keywords" content="<?php echo e($page->seo_keyword?:general()->meta_keyword); ?>" />
<meta name="image" property="og:image" content="<?php echo e(asset($page->image())); ?>" />
<meta name="url" property="og:url" content="<?php echo e(route('pageView',$page->slug?:'no-title')); ?>" />
<link rel="canonical" href="<?php echo e(route('pageView',$page->slug?:'no-title')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startPush('css'); ?>
<style>
 .contact-card {
    background: #fff;
    border-radius: 15px;
    transition: all 0.3s ease-in-out;
    border: 1px solid #f1f1f1;
    cursor: pointer;
}

.contact-card:hover {
    transform: translateY(-8px);
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.12);
}

.contact-card .icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: #64ba68;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: #fff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
}

.contact-card:hover .icon {
    background: #084298;
    transform: scale(1.1);
}

.contact-card .title {
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
}

.contact-card .info {
    font-size: 15px;
    color: #555;
    margin: 0;
}

.contact-card a {
    color: #0d6efd;
    text-decoration: none;
    transition: 0.3s;
}

.contact-card a:hover {
    text-decoration: underline;
}
</style>
<script>
    window.dataLayer = window.dataLayer || [];
    dataLayer.push({
        event: "page_view",
        page_category: "page",
        page_title: "<?php echo e($page->name); ?>",
        page_url: "<?php echo e(route('pageView',$page->slug?:'no-title')); ?>"
    });
</script>
<?php $__env->stopPush(); ?> 

<?php $__env->startSection('contents'); ?>

<!-- Start of Page Header -->

<!-- End of Page Header -->


    <!-- Page Header -->
    <section class="page-header">
        <div class="container" style="background: linear-gradient(rgb(7 15 33 / 80%), rgba(37, 99, 235, 0.8)), url('<?php echo e(asset($page->banner())); ?>');">
            <h1><?php echo e($page->name); ?></h1>
            <p>We'd love to hear from you. Get in touch with us today!</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="section-title">
                <h2>Have Questions?</h2>
                <p>Let's get together, that we can make a happy deal with you</p>
            </div>
            <div class="row">
                <!-- Contact Information -->
                <div class="col-lg-4 mb-4">
                    <div class="contact-info">
                        <h4>Contact Information</h4>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5>Address</h5>
                                <p><?php echo e(general()->address_one); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h5>Phone</h5>
                                <p><?php echo e(general()->mobile); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5>Email</h5>
                                <p><?php echo e(general()->email); ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h5>Business Hours</h5>
                                <p>Saturday - Thursday: 9:00 AM - 6:00 PM<br>Friday: Closed</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="contact-info mt-4">
                        <h4>Follow Us</h4>
                        <div class="contact-social-links">
                            <a href="<?php echo e(general()->facebook_link); ?>" target="_blank" style="background: #3b5998;">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="<?php echo e(general()->twitter_link); ?>" target="_blank" style="background: #1da1f2;">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="<?php echo e(general()->youtube_link); ?>" target="_blank" style="background: #FF0000;">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="<?php echo e(general()->linkedin_link); ?>" target="_blank" style="background: #0077b5;">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="contact-form">
                        <h4>Send Us a Message</h4>
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Full Name *</label>
                                        <input type="text" class="form-control" id="name" placeholder="Your Name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Address *</label>
                                        <input type="email" class="form-control" id="email" placeholder="youremail@example.com">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" placeholder="+8801XX-XXXXXXXX">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="subject">Subject *</label>
                                        <input type="text" class="form-control" id="subject" placeholder="How can we help?">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea class="form-control" id="message" rows="5" placeholder="Tell us more about your project or inquiry..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                            <div id="formMessage" class="mt-3"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Google Map -->
    <section class="map-section" style="padding: 60px 0;">
        <div class="container">
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d228.0308572682484!2d90.3887698525286!3d23.87210540357918!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c41732ab74cb%3A0x427e8e04b15659fa!2sHouse%2024%20Rd%2010%2C%20Dhaka%201230!5e0!3m2!1sen!2sbd!4v1764238264927!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    

    <!-- CTA Section -->
    <section class="cta-section" style="padding: 80px 0; text-align: center;">
        <div class="container" style="background: linear-gradient(135deg, #2563eb, #1e40af); padding: 60px 30px; border-radius: 10px; color: white;">
            <h2 style="font-size: 38px; margin-bottom: 20px;">Ready to Start Your Project?</h2>
            <p style="font-size: 18px; margin-bottom: 30px;">Let's turn your ideas into reality. Contact us today for a free consultation!</p>
            <a href="<?php echo e(general()->mobile); ?>" class="btn btn-outline me-2">
                <i class="fas fa-phone me-2"></i> Call Now
            </a>
            <a href="<?php echo e(general()->email); ?>" class="btn btn-primary">
                <i class="fas fa-envelope me-2"></i> Email Us
            </a>
        </div>
    </section>







<!-- contact us section end-->

<?php $__env->stopSection(); ?> <?php $__env->startPush('js'); ?>

<script src="https://www.google.com/recaptcha/api.js"></script>
<script>
    function onSubmit(token) {
        document.getElementById("contentForm").submit();
    }
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make(welcomeTheme().'layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/curtains/public_html/sub/resources/views/welcome/pages/contactUs.blade.php ENDPATH**/ ?>