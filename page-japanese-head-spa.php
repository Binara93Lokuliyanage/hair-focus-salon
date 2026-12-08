<?php

/**
 * 
 * Japanese Head SPA Page
 * 
 * @package HairFocus
 */

get_header();

get_template_part('template-parts/components/comp-page-hero', null, array(
    'eyebrow' => 'A Japanese ritual',
    'title' => 'A quieter kind of care.',
    'text' => 'Settle in for scalp cleansing, therapeutic massage and a moment to yourself.'
));

get_template_part(
    'template-parts/components/comp-services',
    null,
    array(
        'title' => '',
        'eyebrow' => '',
        'posts_per_page' => -1,
        'section_bg_color' => 'bg-primary',
        'category' => 'spa',
        'show_price' => true,
        'show_button' => true
    )
);

?>

<section class="section-padding-top section-padding-bottom bg-secondary reveal-section">
    <div class="container faq-container">
        <div class="col-2">
            <div class="faq-video">
                <video autoplay muted loop playsinline>
                    <source src="<?php echo get_template_directory_uri(); ?>/assets/videos/japanese-head-spa/head-spa.mp4"
                        type="video/mp4">
                </video>
            </div>
            <div class="faq-content">

    <div class="faq-item">
        <div class="faq-item__title" id="what-is-japanese-head-spa">
            <h4>What is a Japanese Head Spa?</h4>
            <div class="faq-item__icon">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/plus.png"
                    alt="Plus Icon">
            </div>
        </div>
        <div class="faq-item__content" id="what-is-japanese-head-spa-content">
            <p>A Japanese Head Spa is a luxurious treatment that combines scalp care, hair nourishment and deep relaxation. It typically includes scalp cleansing, therapeutic massage and specialised products designed to refresh your scalp and hair.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-item__title" id="benefits-of-head-spa">
            <h4>What are the benefits of a Japanese Head Spa?</h4>
            <div class="faq-item__icon">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/plus.png"
                    alt="Plus Icon">
            </div>
        </div>
        <div class="faq-item__content" id="benefits-of-head-spa-content">
            <p>A Japanese Head Spa helps remove excess oil and product buildup, refresh the scalp, nourish the hair and relieve everyday tension. It also provides a calming experience that encourages relaxation and overall wellbeing.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-item__title" id="head-spa-treatment-duration">
            <h4>How long does a Japanese Head Spa treatment take?</h4>
            <div class="faq-item__icon">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/plus.png"
                    alt="Plus Icon">
            </div>
        </div>
        <div class="faq-item__content" id="head-spa-treatment-duration-content">
            <p>The duration of your treatment depends on the package you choose. Explore our Japanese Head Spa packages to find an experience that suits your needs and schedule.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-item__title" id="head-spa-hair-types">
            <h4>Is a Japanese Head Spa suitable for all hair types?</h4>
            <div class="faq-item__icon">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/plus.png"
                    alt="Plus Icon">
            </div>
        </div>
        <div class="faq-item__content" id="head-spa-hair-types-content">
            <p>Japanese Head Spa treatments are generally suitable for most hair types, including straight, wavy, curly and colour-treated hair. Please let our team know about any specific hair or scalp concerns before your appointment.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-item__title" id="head-spa-for-men">
            <h4>Can men enjoy a Japanese Head Spa treatment?</h4>
            <div class="faq-item__icon">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/plus.png"
                    alt="Plus Icon">
            </div>
        </div>
        <div class="faq-item__content" id="head-spa-for-men-content">
            <p>Absolutely! Japanese Head Spa treatments are suitable for both men and women looking to refresh their scalp, care for their hair and enjoy a relaxing moment away from their daily routine.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-item__title" id="head-spa-treatment-frequency">
            <h4>How often should I have a Japanese Head Spa?</h4>
            <div class="faq-item__icon">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/plus.png"
                    alt="Plus Icon">
            </div>
        </div>
        <div class="faq-item__content" id="head-spa-treatment-frequency-content">
            <p>The ideal frequency depends on your scalp condition, hair care routine and personal preferences. Many people enjoy a monthly treatment as part of their regular self-care routine. Our team can help you determine what works best for you.</p>
        </div>
    </div>

   

</div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
