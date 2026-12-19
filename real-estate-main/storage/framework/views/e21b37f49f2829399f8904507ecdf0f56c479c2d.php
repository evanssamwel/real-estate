<?php $__env->startSection('content'); ?>

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Dedicated Team</span>
                <h2 class="ev-heading">Meet Our Property Advisors</h2>
                <p class="ev-subheading">Experienced local brokers committed to transparent guidance and bespoke service.</p>
            </div>

            <div class="row ev-grid-row">
                <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $agentImg = (Storage::disk('public')->exists('users/'.$agent->image) && $agent->image)
                            ? Storage::url('users/'.$agent->image)
                            : asset('frontend/images/default.png');
                    ?>
                    <div class="col s12 m6 l4 ev-grid-col">
                        <div class="ev-agent-card">
                            <div class="ev-agent-avatar">
                                <img src="<?php echo e($agentImg); ?>" alt="<?php echo e($agent->name); ?>">
                            </div>
                            <h3><a href="<?php echo e(route('agents.show', $agent->id)); ?>"><?php echo e($agent->name); ?></a></h3>
                            <span class="ev-agent-email"><?php echo e($agent->email); ?></span>
                            <p class="ev-agent-bio"><?php echo e(str_limit($agent->about ?: 'Trusted luxury real estate advisor helping clients buy, sell, and lease exceptional homes.', 120)); ?></p>
                            <a href="<?php echo e(route('agents.show', $agent->id)); ?>" class="btn ev-btn-navy waves-effect waves-light">
                                View Portfolio
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="m-t-30 m-b-30 center">
                <?php echo e($agents->links()); ?>

            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>