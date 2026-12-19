<!-- SEARCH SECTION -->
<section class="ev-search-section <?php echo e(Request::is('/') ? 'ev-search-floating' : 'ev-search-inner'); ?>">
    <div class="container">
        <div class="ev-search-card">
            <form action="<?php echo e(route('search')); ?>" method="GET">
                <div class="row m-b-0 ev-search-row">
                    <div class="input-field col s12 m3">
                        <i class="material-icons ev-field-icon">place</i>
                        <input type="text" name="city" id="autocomplete-input" class="autocomplete ev-input" placeholder="City or neighborhood" value="<?php echo e(request('city')); ?>" autocomplete="off">
                    </div>

                    <div class="input-field col s6 m2">
                        <select name="type" class="browser-default ev-select">
                            <option value="">All Types</option>
                            <option value="house" <?php echo e(request('type') == 'house' ? 'selected' : ''); ?>>House / Villa</option>
                            <option value="apartment" <?php echo e(request('type') == 'apartment' ? 'selected' : ''); ?>>Apartment</option>
                        </select>
                    </div>

                    <div class="input-field col s6 m2">
                        <select name="purpose" class="browser-default ev-select">
                            <option value="">Buy or Rent</option>
                            <option value="sale" <?php echo e(request('purpose') == 'sale' ? 'selected' : ''); ?>>For Sale</option>
                            <option value="rent" <?php echo e(request('purpose') == 'rent' ? 'selected' : ''); ?>>For Rent</option>
                        </select>
                    </div>

                    <div class="input-field col s6 m2">
                        <select name="bedroom" class="browser-default ev-select">
                            <option value="">Bedrooms</option>
                            <?php if(isset($bedroomdistinct)): ?>
                                <?php $__currentLoopData = $bedroomdistinct; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bedroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bedroom->bedroom); ?>" <?php echo e(request('bedroom') == $bedroom->bedroom ? 'selected' : ''); ?>>
                                        <?php echo e($bedroom->bedroom); ?> <?php echo e($bedroom->bedroom == 1 ? 'Bed' : 'Beds'); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="input-field col s6 m2">
                        <input type="number" name="maxprice" id="maxprice" class="ev-input ev-input-noicon" placeholder="Max Price ($)" value="<?php echo e(request('maxprice')); ?>">
                    </div>

                    <div class="input-field col s12 m1">
                        <button class="btn ev-search-btn waves-effect waves-light w100" type="submit" title="Search properties">
                            <i class="material-icons">search</i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
