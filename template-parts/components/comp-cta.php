<?php
$args = wp_parse_args($args, array(
    'eyebrow' => 'Hair Focus Salon',
    'title'       => 'Make a Little Time For You.',
    'text'   => 'Expert care, a fresh look a moment of a calm. We look forward to welcome you.',
    'button_link' => '#',
    'button_target' => '_self',
    'button_text' => 'Read More',
));
?>

<section class = "section-padding-top section-padding-bottom bg-dark border-bottom-dark reveal-section">
    <div class = "container comp-cta">
        <p class = "eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
        <h2><?php echo esc_html( $args['title'] ); ?></h2>
        <p><?php echo esc_html( $args['text'] ); ?></p>
        <a href="<?php echo esc_url( $args['button_link'] ); ?>" target="<?php echo esc_attr( $args['button_target'] ); ?>"<?php if ( '_blank' === $args['button_target'] ) : ?> rel="noopener noreferrer"<?php endif; ?> class="btn btn-primary">
            <?php echo esc_html( $args['button_text'] ); ?>
        </a>
    </div>
</section>
