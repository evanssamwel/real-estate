<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map {
        height: 360px;
        width: 100%;
        border-radius: 0 0 12px 12px;
        z-index: 1;
    }

    .jssorl-009-spin img {
        animation-name: jssorl-009-spin;
        animation-duration: 1.6s;
        animation-iteration-count: infinite;
        animation-timing-function: linear;
    }

    @keyframes  jssorl-009-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .jssora106 {display:block;position:absolute;cursor:pointer;}
    .jssora106 .c {fill:#fff;opacity:.75;}
    .jssora106 .a {fill:none;stroke:#0F172A;stroke-width:350;stroke-miterlimit:10;}
    .jssora106:hover .c {opacity:.95;}
    .jssora106:hover .a {opacity:1;}
    .jssora106.jssora106dn .c {opacity:.5;}
    .jssora106.jssora106ds {opacity:.3;pointer-events:none;}

    .jssort101 .p {position: absolute;top:0;left:0;box-sizing:border-box;background:#0F172A;}
    .jssort101 .p .cv {position:relative;top:0;left:0;width:100%;height:100%;box-sizing:border-box;z-index:1;}
    .jssort101 .a {fill:none;stroke:#fff;stroke-width:400;stroke-miterlimit:10;visibility:hidden;}
    .jssort101 .p:hover .cv, .jssort101 .p.pdn .cv {border:none;border-color:transparent;}
    .jssort101 .p:hover{padding:2px;}
    .jssort101 .p:hover .cv {background-color:rgba(15,23,42,0.5);opacity:.35;}
    .jssort101 .p:hover.pdn{padding:0;}
    .jssort101 .p:hover.pdn .cv {border:2px solid #C89B54;background:none;opacity:.35;}
    .jssort101 .pav .cv {border:2px solid #C89B54;opacity:1;}
    .jssort101 .pav .a, .jssort101 .p:hover .a {visibility:visible;}
    .jssort101 .t {position:absolute;top:0;left:0;width:100%;height:100%;border:none;opacity:.7;object-fit:cover;}
    .jssort101 .pav .t, .jssort101 .p:hover .t{opacity:1;}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <!-- SINGLE PROPERTY SECTION -->
    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-detail-header">
                <div>
                    <div class="ev-detail-badges">
                        <span class="ev-badge ev-badge-<?php echo e($property->purpose); ?>">For <?php echo e(ucfirst($property->purpose)); ?></span>
                        <span class="ev-pill-muted"><?php echo e(ucfirst($property->type)); ?></span>
                        <?php if($property->featured == 1): ?>
                            <span class="ev-pill-gold"><i class="material-icons">star</i> Featured</span>
                        <?php endif; ?>
                    </div>
                    <h1 class="ev-detail-title"><?php echo e($property->title); ?></h1>
                    <div class="ev-prop-location ev-detail-loc">
                        <i class="material-icons">place</i>
                        <span><?php echo e($property->address); ?>, <?php echo e($property->city); ?></span>
                    </div>
                </div>
                <div class="ev-detail-price-box">
                    <div class="ev-detail-price">
                        &dollar;<?php echo e(number_format($property->price)); ?><?php if($property->purpose == 'rent'): ?><small>/mo</small><?php endif; ?>
                    </div>
                    <div class="ev-detail-specs">
                        <span><i class="material-icons">hotel</i> <?php echo e($property->bedroom); ?> Beds</span>
                        <span><i class="material-icons">hot_tub</i> <?php echo e($property->bathroom); ?> Baths</span>
                        <span><i class="material-icons">straighten</i> <?php echo e(number_format($property->area)); ?> Sq Ft</span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col s12 m8">
                    <?php if(!$property->gallery->isEmpty()): ?>
                        <div class="ev-detail-card ev-slider-box">
                            <?php echo $__env->make('pages.properties.slider', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
                        </div>
                    <?php else: ?>
                        <?php
                            $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                ? Storage::url('property/'.$property->image)
                                : asset('frontend/images/real_estate.jpg');
                        ?>
                        <div class="ev-detail-card ev-single-hero-img">
                            <img src="<?php echo e($propImg); ?>" alt="<?php echo e($property->title); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>About This Residence</h5>
                        </div>
                        <div class="ev-detail-card-body ev-prose">
                            <?php echo $property->description; ?>

                        </div>
                    </div>

                    <?php if($property->features && count($property->features) > 0): ?>
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Key Features &amp; Amenities</h5>
                            </div>
                            <div class="ev-detail-card-body">
                                <div class="ev-feature-grid">
                                    <?php $__currentLoopData = $property->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="ev-feature-item">
                                            <i class="material-icons">check_circle</i>
                                            <span><?php echo e($feature->name); ?></span>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if(Storage::disk('public')->exists('property/'.$property->floor_plan) && $property->floor_plan): ?>
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Floor Plan</h5>
                            </div>
                            <div class="ev-detail-card-body center">
                                <img src="<?php echo e(Storage::url('property/'.$property->floor_plan)); ?>" alt="<?php echo e($property->title); ?> Floor Plan" class="imgresponsive materialboxed ev-floorplan-img">
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>Neighborhood Location</h5>
                        </div>
                        <div id="map"></div>
                    </div>

                    <?php if($videoembed): ?>
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Video Walkthrough</h5>
                            </div>
                            <div class="ev-detail-card-body center">
                                <?php echo $videoembed; ?>

                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if($property->nearby): ?>
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Nearby Highlights</h5>
                            </div>
                            <div class="ev-detail-card-body ev-prose">
                                <?php echo $property->nearby; ?>

                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head ev-flex-between">
                            <h5><?php echo e($property->comments_count); ?> Comments &amp; Reviews</h5>
                            <?php if(auth()->guard()->check()): ?>
                                <div id="rateYo"></div>
                            <?php endif; ?>
                        </div>
                        <div class="ev-detail-card-body">
                            <?php $__currentLoopData = $property->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($comment->parent_id == NULL): ?>
                                    <?php
                                        $cImg = ($comment->users && Storage::disk('public')->exists('users/'.$comment->users->image))
                                            ? Storage::url('users/'.$comment->users->image)
                                            : asset('frontend/images/default.png');
                                    ?>
                                    <div class="comment">
                                        <div class="author-image">
                                            <span style="background-image:url('<?php echo e($cImg); ?>');"></span>
                                        </div>
                                        <div class="content">
                                            <div class="author-name">
                                                <strong><?php echo e($comment->users->name); ?></strong>
                                                <span class="time"><?php echo e($comment->created_at->diffForHumans()); ?></span>

                                                <?php if(auth()->guard()->check()): ?>
                                                    <span id="commentreplay" class="right replay" data-commentid="<?php echo e($comment->id); ?>">Reply</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="author-comment">
                                                <?php echo e($comment->body); ?>

                                            </div>
                                        </div>
                                        <div id="procomment-<?php echo e($comment->id); ?>"></div>
                                    </div>
                                <?php endif; ?>

                                <?php $__currentLoopData = $comment->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $commentchildren): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $ccImg = ($commentchildren->users && Storage::disk('public')->exists('users/'.$commentchildren->users->image))
                                            ? Storage::url('users/'.$commentchildren->users->image)
                                            : asset('frontend/images/default.png');
                                    ?>
                                    <div class="comment children">
                                        <div class="author-image">
                                            <span style="background-image:url('<?php echo e($ccImg); ?>');"></span>
                                        </div>
                                        <div class="content">
                                            <div class="author-name">
                                                <strong><?php echo e($commentchildren->users->name); ?></strong>
                                                <span class="time"><?php echo e($commentchildren->created_at->diffForHumans()); ?></span>
                                            </div>
                                            <div class="author-comment">
                                                <?php echo e($commentchildren->body); ?>

                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if(auth()->guard()->check()): ?>
                                <div class="comment-box m-l-0">
                                    <h6>Leave a comment</h6>
                                    <form action="<?php echo e(route('property.comment',$property->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="parent" value="0">
                                        <textarea name="body" class="materialize-textarea" placeholder="Share your thoughts or ask a question about this property..."></textarea>
                                        <button type="submit" class="btn ev-btn-navy">Post Comment</button>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <?php if(auth()->guard()->guest()): ?>
                                <div class="comment-login p-t-15">
                                    <p class="grey-text text-darken-1">Sign in to rate this residence or post a comment.</p>
                                    <a href="<?php echo e(route('login')); ?>" class="btn ev-btn-navy">Sign In</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col s12 m4">
                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>Listing Advisor</h5>
                        </div>
                        <div class="ev-detail-card-body">
                            <?php if($property->user): ?>
                                <?php
                                    $agentImg = (Storage::disk('public')->exists('users/'.$property->user->image) && $property->user->image)
                                        ? Storage::url('users/'.$property->user->image)
                                        : asset('frontend/images/default.png');
                                ?>
                                <div class="ev-sidebar-agent">
                                    <img src="<?php echo e($agentImg); ?>" alt="<?php echo e($property->user->name); ?>">
                                    <div>
                                        <h6><?php echo e($property->user->name); ?></h6>
                                        <span><?php echo e($property->user->email); ?></span>
                                    </div>
                                </div>
                                <p class="ev-sidebar-agent-bio"><?php echo e($property->user->about); ?></p>
                                <a href="<?php echo e(route('agents.show', $property->agent_id)); ?>" class="ev-read-more m-b-15">
                                    View Advisor Profile <i class="material-icons">arrow_forward</i>
                                </a>

                                <form class="agent-message-box ev-contact-form" action="" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="agent_id" value="<?php echo e($property->user->id); ?>">
                                    <input type="hidden" name="user_id" value="<?php echo e(auth()->id()); ?>">
                                    <input type="hidden" name="property_id" value="<?php echo e($property->id); ?>">

                                    <div class="box"><input type="text" name="name" placeholder="Your Name" required></div>
                                    <div class="box"><input type="email" name="email" placeholder="Your Email" required></div>
                                    <div class="box"><input type="tel" name="phone" placeholder="Your Phone" required></div>
                                    <div class="box"><textarea name="message" rows="3" placeholder="I'm interested in scheduling a viewing..." required></textarea></div>
                                    <div class="box m-t-10">
                                        <button id="msgsubmitbtn" class="btn ev-btn-gold waves-effect waves-light w100" type="submit">
                                            Request Information
                                            <i class="material-icons right">send</i>
                                        </button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>Browse by City</h5>
                        </div>
                        <div class="ev-detail-card-body">
                            <div class="ev-city-pills ev-city-pills-left">
                                <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a class="ev-city-pill" href="<?php echo e(route('property.city', $city->city_slug)); ?>">
                                        <?php echo e($city->city); ?>

                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>

                    <?php if($relatedproperty && count($relatedproperty) > 0): ?>
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Similar Residences</h5>
                            </div>
                            <div class="ev-detail-card-body">
                                <?php $__currentLoopData = $relatedproperty; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property_related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $relImg = (Storage::disk('public')->exists('property/'.$property_related->image) && $property_related->image)
                                            ? Storage::url('property/'.$property_related->image)
                                            : asset('frontend/images/real_estate.jpg');
                                    ?>
                                    <a href="<?php echo e(route('property.show', $property_related->slug)); ?>" class="ev-related-item">
                                        <img src="<?php echo e($relImg); ?>" alt="<?php echo e($property_related->title); ?>">
                                        <div>
                                            <h6><?php echo e(str_limit($property_related->title, 34)); ?></h6>
                                            <strong>&dollar;<?php echo e(number_format($property_related->price)); ?><?php echo e($property_related->purpose == 'rent' ? '/mo' : ''); ?></strong>
                                        </div>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <?php
        $rating = ($rating == null) ? 0 : $rating;
    ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        $(function(){
            $('.materialboxed').materialbox();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // RATING
            if ($("#rateYo").length) {
                $("#rateYo").rateYo({
                    rating: <?php echo json_encode($rating); ?>,
                    halfStar: true,
                    starWidth: "22px",
                    ratedFill: "#C89B54"
                })
                .on("rateyo.set", function (e, data) {
                    var rating = data.rating;
                    var property_id = <?php echo json_encode($property->id); ?>;
                    var user_id = <?php echo json_encode(auth()->id()); ?>;

                    $.post("<?php echo e(route('property.rating')); ?>", { rating: rating, property_id: property_id, user_id: user_id }, function(data) {
                        if(data.rating && data.rating.rating){
                            M.toast({html: 'Rating: ' + data.rating.rating + ' saved!', classes:'green darken-3'});
                        }
                    });
                });
            }

            // COMMENT REPLY
            $(document).on('click','#commentreplay',function(e){
                e.preventDefault();
                var commentid = $(this).data('commentid');
                $('#procomment-'+commentid).empty().append(
                    `<div class="comment-box">
                        <form action="<?php echo e(route('property.comment',$property->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="parent" value="1">
                            <input type="hidden" name="parent_id" value="`+commentid+`">
                            <textarea name="body" class="materialize-textarea" placeholder="Write a reply..."></textarea>
                            <button type="submit" class="btn ev-btn-navy">Reply</button>
                        </form>
                    </div>`
                );
            });

            // MESSAGE
            $(document).on('submit','.agent-message-box',function(e){
                e.preventDefault();
                var data = $(this).serialize();
                var url = "<?php echo e(route('property.message')); ?>";
                var btn = $('#msgsubmitbtn');

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: data,
                    beforeSend: function() {
                        $(btn).addClass('disabled').html('Sending...<i class="material-icons right">hourglass_empty</i>');
                    },
                    success: function(data) {
                        if (data.message) {
                            M.toast({html: data.message, classes:'green darken-3'});
                        }
                    },
                    error: function(xhr) {
                        M.toast({html: xhr.statusText || 'Could not send message', classes: 'red darken-3'});
                    },
                    complete: function() {
                        $('form.agent-message-box')[0].reset();
                        $(btn).removeClass('disabled').html('Request Information<i class="material-icons right">send</i>');
                    },
                    dataType: 'json'
                });
            });

            // LEAFLET INTERACTIVE MAP (no API key required)
            var lat = parseFloat(<?php echo json_encode($property->location_latitude); ?>) || 25.7617;
            var lng = parseFloat(<?php echo json_encode($property->location_longitude); ?>) || -80.1918;
            if (typeof L !== 'undefined' && document.getElementById('map')) {
                var map = L.map('map').setView([lat, lng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);
                L.marker([lat, lng]).addTo(map)
                    .bindPopup(<?php echo json_encode('<strong>' . $property->title . '</strong><br>' . $property->address); ?>)
                    .openPopup();
            }
        });
    </script>

    <script src="<?php echo e(asset('frontend/js/jssor.slider.min.js')); ?>"></script>
    <script>
        jssor_1_slider_init = function() {
            var jssor_1_SlideshowTransitions = [
                {$Duration:800,$Opacity:2}
            ];
            var jssor_1_options = {
                $AutoPlay: 1,
                $SlideshowOptions: {
                    $Class: $JssorSlideshowRunner$,
                    $Transitions: jssor_1_SlideshowTransitions,
                    $TransitionsOrder: 1
                },
                $ArrowNavigatorOptions: { $Class: $JssorArrowNavigator$ },
                $ThumbnailNavigatorOptions: {
                    $Class: $JssorThumbnailNavigator$,
                    $SpacingX: 6,
                    $SpacingY: 6
                }
            };
            var jssor_1_slider = new $JssorSlider$("jssor_1", jssor_1_options);
            var MAX_WIDTH = 980;
            function ScaleSlider() {
                var containerElement = jssor_1_slider.$Elmt.parentNode;
                var containerWidth = containerElement.clientWidth;
                if (containerWidth) {
                    var expectedWidth = Math.min(MAX_WIDTH || containerWidth, containerWidth);
                    jssor_1_slider.$ScaleWidth(expectedWidth);
                } else {
                    window.setTimeout(ScaleSlider, 30);
                }
            }
            ScaleSlider();
            $Jssor$.$AddEvent(window, "load", ScaleSlider);
            $Jssor$.$AddEvent(window, "resize", ScaleSlider);
            $Jssor$.$AddEvent(window, "orientationchange", ScaleSlider);
        };

        <?php if(!$property->gallery->isEmpty()): ?>
            jssor_1_slider_init();
        <?php endif; ?>
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>