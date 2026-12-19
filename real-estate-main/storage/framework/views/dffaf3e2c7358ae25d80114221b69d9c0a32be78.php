<?php $__env->startSection('content'); ?>

    <section class="ev-section ev-bg-soft">
        <div class="container">

            <div class="ev-section-header">
                <span class="ev-eyebrow">Curated Listings</span>
                <h2 class="ev-heading">Explore Properties</h2>
                <p class="ev-subheading">Filter by city or browse our full collection of homes and apartments.</p>
            </div>

            <div class="ev-city-pills">
                <a href="<?php echo e(route('property')); ?>" class="ev-city-pill <?php echo e(Request::is('property') ? 'active' : ''); ?>">All Cities</a>
                <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('property.city', $city->city_slug)); ?>" class="ev-city-pill <?php echo e(Request::is('property/city/'.$city->city_slug) ? 'active' : ''); ?>">
                        <i class="material-icons">place</i> <?php echo e($city->city); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="row ev-grid-row">
                <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                                <span><i class="material-icons">hotel</i> <strong><?php echo e($property->bedroom); ?></strong> Beds</span>
                                <span><i class="material-icons">hot_tub</i> <strong><?php echo e($property->bathroom); ?></strong> Baths</span>
                                <span><i class="material-icons">straighten</i> <strong><?php echo e(number_format($property->area)); ?></strong> sqft</span>
                            </div>
                        </article>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col s12 center p-30">
                        <p class="ev-subheading">No properties found in this location yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="m-t-30 m-b-30 center">
                <?php echo e($properties->links()); ?>

            </div>

        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    $(function(){
        var js_properties = <?php echo json_encode($properties); ?>;
        if (js_properties && js_properties.data) {
            js_properties.data.forEach(function(element) {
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
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>