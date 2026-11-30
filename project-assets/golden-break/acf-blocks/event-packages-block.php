<?php
$intro = get_field('intro');
?>

<section class="event-packages-block">
    <div class="event-packages-block__inner layout-xl">
        <?php if ($intro) : ?>
            <h2 class="event-packages-block__intro"><?php echo wp_kses_post($intro); ?></h2>
        <?php endif; ?>

        <?php if (have_rows('packages')) : ?>
            <div class="event-packages-block__cards">
                <?php while (have_rows('packages')) : the_row();
                    $title = get_sub_field('title');
                    $meta = get_sub_field('meta');
                    $description = get_sub_field('description');
                    $secondary_description = get_sub_field('secondary_description');
                    $includes_title = get_sub_field('includes_title');
                    $note = get_sub_field('note');
                    $link = get_sub_field('link');
                ?>
                    <article class="event-packages-block__card">
                        <?php if ($title) : ?><h2 class="event-packages-block__title"><?php echo esc_html($title); ?></h2><?php endif; ?>
                        <?php if ($meta) : ?><p class="event-packages-block__meta"><?php echo esc_html($meta); ?></p><?php endif; ?>
                        <?php if ($description) : ?><p class="event-packages-block__description"><?php echo esc_html($description); ?></p><?php endif; ?>
                        <?php if ($secondary_description) : ?><p class="event-packages-block__description event-packages-block__description--secondary"><?php echo esc_html($secondary_description); ?></p><?php endif; ?>
                        <?php if ($includes_title) : ?><h3 class="event-packages-block__includes-title"><?php echo esc_html($includes_title); ?></h3><?php endif; ?>
                        <?php if (have_rows('features')) : ?>
                            <ul class="event-packages-block__list">
                                <?php while (have_rows('features')) : the_row(); $item = get_sub_field('item'); ?>
                                    <?php if ($item) : ?><li><?php GetSvg::import('/assets/img/icons/checkmark.svg'); ?><span><?php echo esc_html($item); ?></span></li><?php endif; ?>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if ($note) : ?><p class="event-packages-block__note"><?php echo esc_html($note); ?></p><?php endif; ?>
                        <?php if (!empty($link['url'])) : ?><a class="event-packages-block__link" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>"><span><?php echo esc_html($link['title']); ?></span><?php GetSvg::import('/assets/img/icons/button-arrow-right.svg'); ?></a><?php endif; ?>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
