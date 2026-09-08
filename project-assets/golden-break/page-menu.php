<?php
/**
 * Template Name: Golden Break Menu
 * Template Post Type: page
 */

get_header();

$page_id = get_queried_object_id();
$eyebrow = function_exists('get_field') ? get_field('menu_eyebrow', $page_id) : '';
$title = function_exists('get_field') ? get_field('menu_title', $page_id) : '';
$description = function_exists('get_field') ? get_field('menu_description', $page_id) : '';
$categories = function_exists('get_field') ? get_field('menu_categories', $page_id) : array();

$title = $title ?: get_the_title($page_id);
$categories = is_array($categories) ? $categories : array();

$format_price = static function ($price) {
    $price = trim((string) $price);

    if ('' === $price) {
        return '';
    }

    return preg_match('/(?:€|eur)$/iu', $price) ? $price : $price . ' €';
};

$visible_categories = array();

foreach ($categories as $category) {
    $has_items = false;

    foreach ((array) ($category['groups'] ?? array()) as $group) {
        if (!empty($group['items'])) {
            $has_items = true;
            break;
        }
    }

    if (!$has_items || empty($category['title'])) {
        continue;
    }

    $category['anchor'] = sanitize_title($category['title']);
    $visible_categories[] = $category;
}
?>

<main class="menu-page">
    <header class="menu-page__hero">
        <div class="menu-page__hero-inner layout-lg">
            <?php if ($eyebrow) : ?>
                <p class="menu-page__eyebrow"><?php echo esc_html($eyebrow); ?></p>
            <?php endif; ?>

            <h1 class="menu-page__title"><?php echo esc_html($title); ?></h1>

            <?php if ($description) : ?>
                <p class="menu-page__intro"><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($visible_categories) : ?>
        <div data-menu-tabs>
        <nav class="menu-page__category-nav" aria-label="<?php esc_attr_e('Menüü kategooriad', 'golden-break'); ?>">
            <div class="menu-page__category-nav-inner layout-lg" role="tablist">
                <?php foreach ($visible_categories as $tab_index => $category) : ?>
                    <button
                        id="menu-tab-<?php echo esc_attr($category['anchor']); ?>"
                        class="menu-page__category-tab"
                        type="button"
                        role="tab"
                        aria-controls="<?php echo esc_attr($category['anchor']); ?>"
                        aria-selected="<?php echo 0 === $tab_index ? 'true' : 'false'; ?>"
                        tabindex="<?php echo 0 === $tab_index ? '0' : '-1'; ?>"
                        data-menu-tab="<?php echo esc_attr($category['anchor']); ?>"
                    ><?php echo esc_html($category['title']); ?></button>
                <?php endforeach; ?>
            </div>
        </nav>

        <div class="menu-page__content layout-lg">
            <?php foreach ($visible_categories as $visible_index => $category) :
                $style = in_array($category['display_style'] ?? '', array('featured', 'cards', 'list', 'wine'), true)
                    ? $category['display_style']
                    : 'list';
            ?>
                <section
                    id="<?php echo esc_attr($category['anchor']); ?>"
                    class="menu-page__category menu-page__category--<?php echo esc_attr($style); ?>"
                    role="tabpanel"
                    aria-labelledby="menu-tab-<?php echo esc_attr($category['anchor']); ?>"
                    data-menu-panel="<?php echo esc_attr($category['anchor']); ?>"
                    <?php echo 0 === $visible_index ? '' : 'hidden'; ?>
                >
                    <div class="menu-page__category-heading">
                        <div>
                            <h2><?php echo esc_html($category['title']); ?></h2>
                            <?php if (!empty($category['description'])) : ?>
                                <p><?php echo esc_html($category['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="menu-page__groups">
                        <?php foreach ((array) ($category['groups'] ?? array()) as $group) :
                            $items = (array) ($group['items'] ?? array());

                            if (!$items) {
                                continue;
                            }
                        ?>
                            <div class="menu-page__group">
                                <?php if (!empty($group['title'])) : ?>
                                    <h3 class="menu-page__group-title"><?php echo esc_html($group['title']); ?></h3>
                                <?php endif; ?>

                                <?php if ('wine' === $style) : ?>
                                    <div class="menu-page__wine-table" role="table" aria-label="<?php echo esc_attr($group['title'] ?: $category['title']); ?>">
                                        <div class="menu-page__wine-row menu-page__wine-row--head" role="row">
                                            <span role="columnheader"><span class="screen-reader-text"><?php esc_html_e('Nimetus', 'golden-break'); ?></span></span>
                                            <span role="columnheader">12 cl</span>
                                            <span role="columnheader">75 cl</span>
                                        </div>

                                        <?php foreach ($items as $item) : ?>
                                            <div class="menu-page__wine-row" role="row">
                                                <span class="menu-page__wine-name" role="cell">
                                                    <?php echo esc_html($item['name'] ?? ''); ?>
                                                    <?php if (!empty($item['description'])) : ?>
                                                        <small><?php echo esc_html($item['description']); ?></small>
                                                    <?php endif; ?>
                                                </span>
                                                <span role="cell"><?php echo esc_html($format_price($item['glass_price'] ?? '')); ?></span>
                                                <span role="cell"><?php echo esc_html($format_price($item['bottle_price'] ?? '')); ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else : ?>
                                    <div class="menu-page__items">
                                        <?php foreach ($items as $item) :
                                            $image = $item['image'] ?? false;
                                            $image_id = is_array($image) ? ($image['ID'] ?? 0) : (int) $image;
                                        ?>
                                            <article class="menu-page__item<?php echo 'featured' === $style ? ($image_id ? ' menu-page__item--has-image' : ' menu-page__item--no-image') : ''; ?>">
                                                <?php if ('featured' === $style && $image_id) : ?>
                                                    <div class="menu-page__item-media">
                                                        <?php echo wp_get_attachment_image($image_id, 'medium_large', false, array('loading' => 'lazy')); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="menu-page__item-content">
                                                    <div class="menu-page__item-heading">
                                                        <h4><?php echo esc_html($item['name'] ?? ''); ?></h4>
                                                        <?php if (!empty($item['price'])) : ?>
                                                            <span class="menu-page__item-price"><?php echo esc_html($format_price($item['price'])); ?></span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <?php if (!empty($item['description'])) : ?>
                                                        <p><?php echo esc_html($item['description']); ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            </article>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
