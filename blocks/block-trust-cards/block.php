<?php
if (!defined('ABSPATH')) {
    exit;
}

if (get_field('toggle_block')):
    foreach (get_block_fields($block) as $key => $value) $$key = $value;
?>

    <section<?= get_block_id_attribute($block_id ?? '') ?>
        class="block trust-cards <?php if (!$background_image) echo "bg-bicolor"; ?><?= !empty($block['className']) ? ' ' . esc_attr($block['className']) : '' ?>"<?= block_style_attribute($block) ?>
        <?= get_block_extract_attribute($extract_block_from_content ?? false, $place ?? '') ?>>

        <?php
        if (isset($background_image) && $background_image) img_print_picture_tag(img: $background_image, is_cover: true, classes: "trust-cards__bg bg-image gradient-overlay", context: 'block/trust-cards/background');
        ?>

        <div class="trust-cards__wrapper container">
            <div class="trust-cards__inner border-box">

                <?php if ($title): ?>
                    <?php
                    print_title($title, $title_tag, "trust-cards__title tx-center");
                    get_template_part('template-parts/ampersand', 'separator', array('classes' => 'trust-cards__separator'));
                    ?>
                <?php endif ?>


                <div class="trust-cards__grid tx-center">

                    <?php if (!empty($heading_card["first_line"]) || !empty($heading_card["second_line"])): ?>
                        <div class="trust-card trust-card--heading">
                            <div class="trust-card__wrapper">
                                <div class="trust-card__inner border-box">
                                    <?php
                                    echo "<span>" . wp_kses_post($heading_card['first_line'] ?? '') . "</span>";
                                    get_template_part('template-parts/ampersand', 'separator', array('classes' => 'trust-card__separator'));
                                    echo "<span>" . wp_kses_post($heading_card['second_line'] ?? '') . "</span>";
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>

                    <?php if ($intro_card_content): ?>
                        <div class="trust-card trust-card--intro">
                            <div class="trust-card__wrapper">
                                <div class="trust-card__inner border-box">
                                    <div class="formatted-text">
                                        <?= $intro_card_content ?? '' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>

                    <?php if (!empty($items)): ?>
                        <div class="trust-cards__carousel">
                            <div class="splide"<?= get_carousel_autoplay_attr($carousel_autoplay ?? false) ?>>
                                <div class="splide__track">
                                    <ol class="trust-cards__list splide__list">

                                        <?php
                                        $i = 1;
                                        foreach ($items as $item) :
                                            if (!empty($item)):
                                        ?>
                                                <li class="trust-card splide__slide">
                                                    <div class="trust-card__wrapper">
                                                        <div class="trust-card__inner">
                                                            <span class="trust-card__number"><?= $i ?></span>

                                                            <p class="trust-card__title"><?= wp_kses_post($item['title'] ?? '') ?></p>

                                                            <p class="trust-card__content"><?= wp_kses_post($item['content'] ?? '') ?></p>
                                                        </div>
                                                    </div>
                                                </li>
                                        <?php
                                                $i++;
                                            endif;
                                        endforeach;
                                        ?>

                                    </ol>
                                </div>

                                <?php
                                get_template_part('template-parts/splide', 'navigation', array(
                                    'nav_link' => isset($cta_link) && $cta_link ? $cta_link : null,
                                    'classes' => 'trust-cards__arrows'
                                ));
                                ?>

                            </div>
                        </div>
                    <?php endif ?>

                </div>

            </div>
        </div>

    </section>

<?php
endif;
?>