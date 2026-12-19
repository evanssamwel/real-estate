<?php $__env->startSection('content'); ?>

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Visual Lookbook</span>
                <h2 class="ev-heading">Architectural Gallery</h2>
                <p class="ev-subheading">Click any photograph to view full-resolution details of our featured residences and interiors.</p>
            </div>

            <div class="row ev-grid-row">
                <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(Storage::disk('public')->exists('gallery/'.$gallery->image) && $gallery->image): ?>
                        <div class="col s12 m6 l4 ev-grid-col">
                            <div class="card ev-gallery-card">
                                <div class="card-image ev-gallery-media">
                                    <img class="materialboxed" src="<?php echo e(Storage::url('gallery/'.$gallery->image)); ?>" alt="EstateVista Residence Photo">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="m-t-30 m-b-30 center">
                <?php echo e($galleries->links()); ?>

            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    $(document).ready(function(){
        $('.materialboxed').materialbox();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>