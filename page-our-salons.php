<?php
/**
 * Our Salons page.
 * Template Name: Our Salons
 *
 * @package HairFocus
 */

get_header();



get_template_part('template-parts/components/comp-page-hero', null, array(
    'eyebrow' => 'Our Salons',
    'title' => 'Two salons. One warm welcome.',
    'text' => 'Thoughtful consultations, technical craft and service that feels genuinely personal—from everyday maintenance to transformative colour.'
));

?>

<section class="section-padding-bottom bg-primary reveal-section">
    <div class="container col-2">
        <div class="card branch-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/branches/clayton.webp"
                alt="Hero Banner">
            <div class="branch-card__content">
                <div class="col-2">
                    <div>
                        <h4>Clayton</h4>
                        <p>1462 North Rd, <br>Clayton VIC 3168</p>
                    </div>
                    <div>
                        <div class="branch-card__hours-wrapper">
                            <div>
                                <p>Monday</p>
                                <p>Tuesday</p>
                                <p>Wednesday</p>
                                <p>Thursday</p>
                                <p>Friday</p>
                                <p>Saturday</p>
                                <p>Sunday</p>
                            </div>

                            <div>
                                <p>9.00am - 8.00pm</p>
                                <p>9.00am - 8.00pm</p>
                                <p>9.00am - 8.00pm</p>
                                <p>9.00am - 8.00pm</p>
                                <p>9.00am - 8.00pm</p>
                                <p>Closed</p>
                                <p>Closed</p>
                            </div>
                        </div>
                    </div>
                </div>


                <a href="https://www.fresha.com/book-now/hair-focus-salon-gqjlsyzm/all-offer?share=true&pId=2579928" target="_blank" class="btn btn-primary">
                    Book Here
                    <span>→</span>
                </a>
            </div>

        </div>
        <div class="card branch-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/branches/cranbourne-west.webp"
                alt="Hero Banner">
            <div class="branch-card__content">
                <div class="col-2">
                    <div>
                        <h4>Cranbourne West</h4>
                        <p>4 Glasson Wy, <br>Cranbourne West VIC 3799</p>
                    </div>
                    <div>
                        <div class="branch-card__hours-wrapper">
                            <div>
                                <p>Monday</p>
                                <p>Tuesday</p>
                                <p>Wednesday</p>
                                <p>Thursday</p>
                                <p>Friday</p>
                                <p>Saturday</p>
                                <p>Sunday</p>
                            </div>

                            <div>
                                <p>9.00am - 7.00pm</p>
                                <p>9.00am - 7.00pm</p>
                                <p>9.00am - 7.00pm</p>
                                <p>9.00am - 7.00pm</p>
                                <p>9.00am - 7.00pm</p>
                                <p>9.00am - 5.00pm</p>
                                <p>9.00am - 5.00pm</p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="https://www.fresha.com/book-now/hair-focus-salon-gqjlsyzm/all-offer?share=true&pId=2579928" target="_blank" class="btn btn-primary">
                    Book Here
                    <span>→</span>
                </a>
            </div>

        </div>
    </div>
</section>

<?php

get_template_part('template-parts/components/comp-salon-gallery', null, array(

));

get_template_part('template-parts/components/comp-cta', null, array(
    'eyebrow' => 'Hair Focus Salon',
    'title' => 'Make a Little Time For You.',
    'text' => 'Expert care, a fresh look a moment of a calm. We look forward to welcome you.',
    'button_link' => '#',
    'button_text' => 'Book Now',
));

get_footer();
?>