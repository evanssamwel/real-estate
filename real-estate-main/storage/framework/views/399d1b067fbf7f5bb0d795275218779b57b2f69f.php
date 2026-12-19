<section class="ev-hero-wrap">
    <div class="carousel carousel-slider center ev-hero-carousel">
        <?php if($sliders && count($sliders) > 0): ?>
            <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $sliderBg = (Storage::disk('public')->exists('slider/'.$slider->image) && $slider->image)
                        ? Storage::url('slider/'.$slider->image)
                        : asset('frontend/images/real_estate.jpg');
                ?>
                <div class="carousel-item ev-hero-slide" style="background-image: url('<?php echo e($sliderBg); ?>');" href="#slide-<?php echo e($slider->id); ?>!">
                    <div class="ev-hero-overlay"></div>
                    <div class="ev-hero-content container">
                        <span class="ev-hero-kicker">Curated Architectural Residences</span>
                        <h1 class="ev-hero-title"><?php echo e($slider->title); ?></h1>
                        <p class="ev-hero-subtitle"><?php echo e($slider->description); ?></p>
                        <div class="ev-hero-actions">
                            <a href="<?php echo e(route('property')); ?>" class="btn-large ev-btn-gold waves-effect waves-light">
                                Explore Properties
                                <i class="material-icons right">arrow_forward</i>
                            </a>
                            <a href="<?php echo e(route('agents')); ?>" class="btn-large ev-btn-outline waves-effect waves-light">
                                Meet Our Advisors
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <div class="carousel-item ev-hero-slide" style="background-image: url('<?php echo e(asset('frontend/images/real_estate.jpg')); ?>');" href="#slide-default!">
                <div class="ev-hero-overlay"></div>
                <div class="ev-hero-content container">
                    <span class="ev-hero-kicker">Curated Architectural Residences</span>
                    <h1 class="ev-hero-title">Find a Place You'll Love to Call Home</h1>
                    <p class="ev-hero-subtitle">Discover handpicked modern villas, city penthouses, and serene coastal retreats.</p>
                    <div class="ev-hero-actions">
                        <a href="<?php echo e(route('property')); ?>" class="btn-large ev-btn-gold waves-effect waves-light">
                            Explore Properties
                            <i class="material-icons right">arrow_forward</i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if($sliders && count($sliders) > 1): ?>
        <button type="button" class="ev-hero-arrow hero-nav-prev" aria-label="Previous slide">
            <i class="material-icons">chevron_left</i>
        </button>
        <button type="button" class="ev-hero-arrow hero-nav-next" aria-label="Next slide">
            <i class="material-icons">chevron_right</i>
        </button>
    <?php endif; ?>
</section>
