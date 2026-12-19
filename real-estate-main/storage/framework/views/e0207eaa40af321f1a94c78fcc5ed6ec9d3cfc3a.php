<?php $__env->startSection('content'); ?>

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Editorial Journal</span>
                <h2 class="ev-heading">Architecture &amp; Market Stories</h2>
                <p class="ev-subheading">Perspectives on design, neighborhoods, and real estate investment.</p>
            </div>

            <div class="row">
                <div class="col s12 m8">
                    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $postImg = (Storage::disk('public')->exists('posts/'.$post->image) && $post->image)
                                ? Storage::url('posts/'.$post->image)
                                : asset('frontend/images/real_estate.jpg');
                        ?>
                        <article class="card ev-blog-list-card">
                            <div class="ev-blog-list-media">
                                <a href="<?php echo e(route('blog.show', $post->slug)); ?>">
                                    <img src="<?php echo e($postImg); ?>" alt="<?php echo e($post->title); ?>">
                                </a>
                            </div>
                            <div class="card-content ev-blog-body">
                                <div class="ev-blog-meta">
                                    <a href="<?php echo e(route('blog.author', $post->user->username)); ?>"><i class="material-icons">person</i> <?php echo e($post->user->name); ?></a>
                                    <span><i class="material-icons">schedule</i> <?php echo e($post->created_at->diffForHumans()); ?></span>
                                    <span><i class="material-icons">visibility</i> <?php echo e($post->view_count); ?></span>
                                    <a href="<?php echo e(route('blog.show', $post->slug) . '#comments'); ?>"><i class="material-icons">comment</i> <?php echo e($post->comments_count); ?></a>
                                </div>
                                <h3 class="ev-blog-title">
                                    <a href="<?php echo e(route('blog.show', $post->slug)); ?>"><?php echo e($post->title); ?></a>
                                </h3>
                                <p class="ev-blog-excerpt"><?php echo e(str_limit(strip_tags($post->body), 180)); ?></p>
                                <div class="ev-blog-footer-row">
                                    <div class="ev-blog-tags">
                                        <?php $__currentLoopData = $post->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e(route('blog.categories', $category->slug)); ?>" class="ev-tag-pill"><?php echo e($category->name); ?></a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php $__currentLoopData = $post->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e(route('blog.tags', $tag->slug)); ?>" class="ev-tag-pill ev-tag-subtle">#<?php echo e($tag->name); ?></a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <a href="<?php echo e(route('blog.show', $post->slug)); ?>" class="ev-read-more">
                                        Read More <i class="material-icons">arrow_forward</i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="m-t-30 m-b-30 center">
                        <?php echo e($posts->appends(['month' => Request::get('month'), 'year' => Request::get('year')])->links()); ?>

                    </div>
                </div>

                <div class="col s12 m4">
                    <?php echo $__env->make('pages.blog.sidebar', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
                </div>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>