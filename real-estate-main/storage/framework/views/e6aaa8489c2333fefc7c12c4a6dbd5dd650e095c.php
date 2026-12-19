<?php $__env->startSection('content'); ?>

    <!-- FEATURED PROPERTIES SECTION -->
    <section class="ev-section ev-bg-white">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Handpicked Portfolio</span>
                <h2 class="ev-heading">Featured Residences</h2>
                <p class="ev-subheading">Explore architectural homes and luxury apartments curated for light, craft, and location.</p>
            </div>

            <div class="row ev-grid-row">
                <?php $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                            ? Storage::url('property/'.$property->image)
                            : asset('frontend/images/real_estate.jpg');
                    ?>
                    <div class="col s12 m6 l4 ev-grid-col">
                        <article class="card ev-prop-card">
                            <div class="card-image ev-prop-media">
                                <a href="<?php echo e(route('property.show', $property->slug)); ?>">
                                    <img src="<?php echo e($propImg); ?>" alt="<?php echo e($property->title); ?>" loading="lazy">
                                </a>
                                <span class="ev-badge ev-badge-<?php echo e($property->purpose); ?>">
                                    For <?php echo e(ucfirst($property->purpose)); ?>

                                </span>
                                <?php if($property->featured == 1): ?>
                                    <span class="ev-badge-featured" title="Featured Residence">
                                        <i class="material-icons">star</i> Featured
                                    </span>
                                <?php endif; ?>
                                <div class="ev-price-tag">
                                    &dollar;<?php echo e(number_format($property->price)); ?><?php if($property->purpose == 'rent'): ?><small>/mo</small><?php endif; ?>
                                </div>
                            </div>

                            <div class="card-content ev-prop-body">
                                <div class="ev-prop-meta-top">
                                    <span class="ev-prop-type"><?php echo e(ucfirst($property->type)); ?> &middot; <?php echo e(ucfirst($property->city)); ?></span>
                                    <div class="ev-rating-wrap" id="propertyrating-<?php echo e($property->id); ?>"></div>
                                </div>

                                <h3 class="ev-prop-title">
                                    <a href="<?php echo e(route('property.show', $property->slug)); ?>" title="<?php echo e($property->title); ?>">
                                        <?php echo e(str_limit($property->title, 42)); ?>

                                    </a>
                                </h3>

                                <div class="ev-prop-location">
                                    <i class="material-icons">place</i>
                                    <span><?php echo e($property->address); ?></span>
                                </div>
                            </div>

                            <div class="card-action ev-prop-specs">
                                <span title="Bedrooms">
                                    <i class="material-icons">hotel</i>
                                    <strong><?php echo e($property->bedroom); ?></strong> Beds
                                </span>
                                <span title="Bathrooms">
                                    <i class="material-icons">hot_tub</i>
                                    <strong><?php echo e($property->bathroom); ?></strong> Baths
                                </span>
                                <span title="Floor Area">
                                    <i class="material-icons">straighten</i>
                                    <strong><?php echo e(number_format($property->area)); ?></strong> sqft
                                </span>
                            </div>
                        </article>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="center m-t-30">
                <a href="<?php echo e(route('property')); ?>" class="btn-large ev-btn-navy waves-effect waves-light">
                    View All Properties
                    <i class="material-icons right">arrow_forward</i>
                </a>
            </div>
        </div>
    </section>

    <!-- SERVICE SECTION -->
    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Full-Service Brokerage</span>
                <h2 class="ev-heading">How We Help You Move</h2>
                <p class="ev-subheading">Thoughtful guidance from private search through closing day.</p>
            </div>

            <div class="row ev-grid-row">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col s12 m4 ev-grid-col">
                        <div class="ev-service-card">
                            <div class="ev-service-icon">
                                <i class="material-icons"><?php echo e($service->icon); ?></i>
                            </div>
                            <h3><?php echo e($service->title); ?></h3>
                            <p><?php echo e($service->description); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section class="ev-section ev-bg-navy">
        <div class="container">
            <div class="ev-section-header ev-header-light">
                <span class="ev-eyebrow">Client Stories</span>
                <h2 class="ev-heading">Trusted by Homeowners</h2>
                <p class="ev-subheading">What buyers, sellers, and relocating families say about working with our advisors.</p>
            </div>

            <div class="row ev-grid-row">
                <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $testImg = (Storage::disk('public')->exists('testimonial/'.$testimonial->image) && $testimonial->image)
                            ? Storage::url('testimonial/'.$testimonial->image)
                            : asset('frontend/images/default.png');
                    ?>
                    <div class="col s12 m4 ev-grid-col">
                        <div class="ev-testimonial-card">
                            <div class="ev-stars" aria-label="5 out of 5 stars">
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                            </div>
                            <p class="ev-quote">&ldquo;<?php echo e($testimonial->testimonial); ?>&rdquo;</p>
                            <div class="ev-testimonial-author">
                                <img src="<?php echo e($testImg); ?>" alt="<?php echo e($testimonial->name); ?>">
                                <div>
                                    <strong><?php echo e($testimonial->name); ?></strong>
                                    <span>Verified Client</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- BLOG SECTION -->
    <section class="ev-section ev-bg-white">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Editorial Journal</span>
                <h2 class="ev-heading">Architecture &amp; Market Insights</h2>
                <p class="ev-subheading">Design inspiration, interior craft, and guidance for buyers and homeowners.</p>
            </div>

            <div class="row ev-grid-row">
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $postImg = (Storage::disk('public')->exists('posts/'.$post->image) && $post->image)
                            ? Storage::url('posts/'.$post->image)
                            : asset('frontend/images/real_estate.jpg');
                    ?>
                    <div class="col s12 m4 ev-grid-col">
                        <article class="card ev-blog-card">
                            <div class="card-image ev-blog-media">
                                <a href="<?php echo e(route('blog.show', $post->slug)); ?>">
                                    <img src="<?php echo e($postImg); ?>" alt="<?php echo e($post->title); ?>" loading="lazy">
                                </a>
                                <?php if($post->categories->first()): ?>
                                    <span class="ev-blog-cat"><?php echo e($post->categories->first()->name); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="card-content ev-blog-body">
                                <div class="ev-blog-meta">
                                    <span><i class="material-icons">person</i> <?php echo e($post->user->name); ?></span>
                                    <span><i class="material-icons">schedule</i> <?php echo e($post->created_at->diffForHumans()); ?></span>
                                </div>
                                <h3 class="ev-blog-title">
                                    <a href="<?php echo e(route('blog.show', $post->slug)); ?>"><?php echo e($post->title); ?></a>
                                </h3>
                                <p class="ev-blog-excerpt"><?php echo e(str_limit(strip_tags($post->body), 125)); ?></p>
                                <a href="<?php echo e(route('blog.show', $post->slug)); ?>" class="ev-read-more">
                                    Read Article <i class="material-icons">arrow_forward</i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    $(function(){
        var js_properties = <?php echo json_encode($properties); ?>;
        js_properties.forEach(function(element) {
            if(element.rating){
                var elmt = element.rating;
                var sum = 0;
                for(var i = 0; i < elmt.length; i++){
                    sum += parseFloat(elmt[i].rating);
                }
                var avg = elmt.length ? (sum / elmt.length) : 0;
                $("#propertyrating-" + element.id).rateYo({
                    rating: isNaN(avg) ? 0 : avg,
                    starWidth: "15px",
                    ratedFill: "#C89B54",
                    normalFill: "#E2E8F0",
                    readOnly: true
                });
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>