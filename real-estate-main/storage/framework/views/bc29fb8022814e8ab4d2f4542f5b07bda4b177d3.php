<?php $__env->startSection('content'); ?>

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="row">
                <div class="col s12 m4">
                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>Refine Search</h5>
                        </div>
                        <div class="ev-detail-card-body">
                            <form class="ev-sidebar-form" action="<?php echo e(route('search')); ?>" method="GET">
                                <div class="m-b-10">
                                    <label class="ev-form-label">City</label>
                                    <input type="text" name="city" id="autocomplete-input-sidebar" class="autocomplete ev-input ev-input-noicon" placeholder="e.g. Miami, New York" value="<?php echo e(request('city')); ?>" autocomplete="off">
                                </div>

                                <div class="m-b-10">
                                    <label class="ev-form-label">Property Type</label>
                                    <select name="type" class="browser-default ev-select">
                                        <option value="">Any Type</option>
                                        <option value="house" <?php echo e(request('type') == 'house' ? 'selected' : ''); ?>>House / Villa</option>
                                        <option value="apartment" <?php echo e(request('type') == 'apartment' ? 'selected' : ''); ?>>Apartment</option>
                                    </select>
                                </div>

                                <div class="m-b-10">
                                    <label class="ev-form-label">Purpose</label>
                                    <select name="purpose" class="browser-default ev-select">
                                        <option value="">Buy or Rent</option>
                                        <option value="sale" <?php echo e(request('purpose') == 'sale' ? 'selected' : ''); ?>>For Sale</option>
                                        <option value="rent" <?php echo e(request('purpose') == 'rent' ? 'selected' : ''); ?>>For Rent</option>
                                    </select>
                                </div>

                                <div class="row m-b-0">
                                    <div class="col s6 p-l-0">
                                        <label class="ev-form-label">Bedrooms</label>
                                        <select name="bedroom" class="browser-default ev-select">
                                            <option value="">Any</option>
                                            <?php $__currentLoopData = $bedroomdistinct; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bedroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($bedroom->bedroom); ?>" <?php echo e(request('bedroom') == $bedroom->bedroom ? 'selected' : ''); ?>><?php echo e($bedroom->bedroom); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="col s6 p-r-0">
                                        <label class="ev-form-label">Bathrooms</label>
                                        <select name="bathroom" class="browser-default ev-select">
                                            <option value="">Any</option>
                                            <?php $__currentLoopData = $bathroomdistinct; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bathroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($bathroom->bathroom); ?>" <?php echo e(request('bathroom') == $bathroom->bathroom ? 'selected' : ''); ?>><?php echo e($bathroom->bathroom); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row m-b-0 m-t-10">
                                    <div class="col s6 p-l-0">
                                        <label class="ev-form-label">Min Price</label>
                                        <input type="number" name="minprice" class="ev-input ev-input-noicon" placeholder="$0" value="<?php echo e(request('minprice')); ?>">
                                    </div>
                                    <div class="col s6 p-r-0">
                                        <label class="ev-form-label">Max Price</label>
                                        <input type="number" name="maxprice" class="ev-input ev-input-noicon" placeholder="Any" value="<?php echo e(request('maxprice')); ?>">
                                    </div>
                                </div>

                                <div class="row m-b-0 m-t-10">
                                    <div class="col s6 p-l-0">
                                        <label class="ev-form-label">Min Sq Ft</label>
                                        <input type="number" name="minarea" class="ev-input ev-input-noicon" placeholder="0" value="<?php echo e(request('minarea')); ?>">
                                    </div>
                                    <div class="col s6 p-r-0">
                                        <label class="ev-form-label">Max Sq Ft</label>
                                        <input type="number" name="maxarea" class="ev-input ev-input-noicon" placeholder="Any" value="<?php echo e(request('maxarea')); ?>">
                                    </div>
                                </div>

                                <div class="m-t-15 m-b-15">
                                    <div class="switch">
                                        <label>
                                            <input type="checkbox" name="featured" <?php echo e(request('featured') ? 'checked' : ''); ?>>
                                            <span class="lever"></span>
                                            Featured Only
                                        </label>
                                    </div>
                                </div>

                                <button class="btn ev-btn-navy waves-effect waves-light w100" type="submit">
                                    <i class="material-icons left">search</i>
                                    Apply Filters
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col s12 m8">
                    <div class="ev-search-results-bar">
                        <h4>Search Results</h4>
                        <span><?php echo e($properties->total()); ?> <?php echo e($properties->total() == 1 ? 'residence' : 'residences'); ?> found</span>
                    </div>

                    <div class="row ev-grid-row">
                        <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                    ? Storage::url('property/'.$property->image)
                                    : asset('frontend/images/real_estate.jpg');
                            ?>
                            <div class="col s12 m6 ev-grid-col">
                                <article class="card ev-prop-card">
                                    <div class="card-image ev-prop-media">
                                        <a href="<?php echo e(route('property.show', $property->slug)); ?>">
                                            <img src="<?php echo e($propImg); ?>" alt="<?php echo e($property->title); ?>" loading="lazy">
                                        </a>
                                        <span class="ev-badge ev-badge-<?php echo e($property->purpose); ?>">For <?php echo e(ucfirst($property->purpose)); ?></span>
                                        <div class="ev-price-tag">
                                            &dollar;<?php echo e(number_format($property->price)); ?><?php if($property->purpose == 'rent'): ?><small>/mo</small><?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="card-content ev-prop-body">
                                        <span class="ev-prop-type"><?php echo e(ucfirst($property->type)); ?> &middot; <?php echo e(ucfirst($property->city)); ?></span>
                                        <h3 class="ev-prop-title">
                                            <a href="<?php echo e(route('property.show', $property->slug)); ?>"><?php echo e(str_limit($property->title, 40)); ?></a>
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
                            <div class="col s12">
                                <div class="ev-detail-card center p-30">
                                    <i class="material-icons large grey-text">search_off</i>
                                    <h5>No matching residences found</h5>
                                    <p class="grey-text">Try adjusting your price range, bedroom count, or clearing the city filter.</p>
                                    <a href="<?php echo e(route('property')); ?>" class="btn ev-btn-gold m-t-15">View All Properties</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="m-t-25 m-b-30 center">
                        <?php echo e($properties->appends([
                                'city'      => Request::get('city'),
                                'type'      => Request::get('type'),
                                'purpose'   => Request::get('purpose'),
                                'bedroom'   => Request::get('bedroom'),
                                'bathroom'  => Request::get('bathroom'),
                                'minprice'  => Request::get('minprice'),
                                'maxprice'  => Request::get('maxprice'),
                                'minarea'   => Request::get('minarea'),
                                'maxarea'   => Request::get('maxarea'),
                                'featured'  => Request::get('featured')
                            ])->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>