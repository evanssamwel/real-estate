<footer class="page-footer ev-footer">
    <div class="container">
        <div class="row">
            <div class="col m4 s12">
                <div class="ev-footer-brand">
                    <span class="ev-brand-icon"><i class="material-icons">apartment</i></span>
                    <span class="ev-brand-text">
                        <?php if(isset($navbarsettings[0]) && $navbarsettings[0]['name']): ?>
                            <?php echo e($navbarsettings[0]['name']); ?>

                        <?php else: ?>
                            EstateVista
                        <?php endif; ?>
                    </span>
                </div>
                <?php if(isset($footersettings[0]) && $footersettings[0]['aboutus']): ?>
                    <p class="ev-footer-bio"><?php echo e($footersettings[0]['aboutus']); ?></p>
                <?php else: ?>
                    <p class="ev-footer-bio">Curated architectural residences, waterfront villas, and modern city apartments backed by trusted local advisors.</p>
                <?php endif; ?>
            </div>

            <div class="col m5 s12">
                <h5 class="ev-footer-heading">Recent Listings</h5>
                <ul class="ev-footer-listings">
                    <?php $__currentLoopData = $footerproperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $thumbUrl = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                ? Storage::url('property/'.$property->image)
                                : asset('frontend/images/real_estate.jpg');
                        ?>
                        <li>
                            <a href="<?php echo e(route('property.show',$property->slug)); ?>" class="ev-footer-prop">
                                <img src="<?php echo e($thumbUrl); ?>" alt="<?php echo e($property->title); ?>" class="ev-footer-thumb">
                                <div>
                                    <div class="ev-footer-prop-title"><?php echo e(str_limit($property->title, 36)); ?></div>
                                    <div class="ev-footer-prop-meta">
                                        &dollar;<?php echo e(number_format($property->price)); ?><?php echo e($property->purpose == 'rent' ? '/mo' : ''); ?>

                                        &middot; <?php echo e($property->bedroom); ?> Bed &middot; <?php echo e($property->bathroom); ?> Bath
                                    </div>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <div class="col m3 s12">
                <h5 class="ev-footer-heading">Explore</h5>
                <ul class="ev-footer-menu">
                    <li><a href="<?php echo e(route('property')); ?>">All Properties</a></li>
                    <li><a href="<?php echo e(route('agents')); ?>">Our Advisors</a></li>
                    <li><a href="<?php echo e(route('gallery')); ?>">Photo Gallery</a></li>
                    <li><a href="<?php echo e(route('blog')); ?>">Design Journal</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>">Contact Concierge</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-copyright ev-footer-bottom">
        <div class="container">
            <div class="ev-footer-bottom-inner">
                <span>
                    <?php if(isset($footersettings[0]) && $footersettings[0]['footer']): ?>
                        <?php echo e($footersettings[0]['footer']); ?>

                    <?php else: ?>
                        &copy; <?php echo e(date('Y')); ?> EstateVista Realty. All rights reserved.
                    <?php endif; ?>
                </span>

                <div class="ev-footer-socials">
                    <?php if(isset($footersettings[0]) && $footersettings[0]['facebook']): ?>
                        <a href="<?php echo e($footersettings[0]['facebook']); ?>" target="_blank" rel="noopener">Facebook</a>
                    <?php endif; ?>
                    <?php if(isset($footersettings[0]) && $footersettings[0]['twitter']): ?>
                        <a href="<?php echo e($footersettings[0]['twitter']); ?>" target="_blank" rel="noopener">Twitter</a>
                    <?php endif; ?>
                    <?php if(isset($footersettings[0]) && $footersettings[0]['linkedin']): ?>
                        <a href="<?php echo e($footersettings[0]['linkedin']); ?>" target="_blank" rel="noopener">LinkedIn</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</footer>
