<?php
if (!is_front_page() || !function_exists('get_field')) {
    return;
}

$page_id = get_queried_object_id();

if (!get_field('hf_announcement_enabled', $page_id)) {
    return;
}

$title = trim((string) get_field('hf_announcement_title', $page_id));
$message = trim((string) get_field('hf_announcement_message', $page_id));

if ($title === '' || $message === '') {
    return;
}

$button = get_field('hf_announcement_button', $page_id);
$button = is_array($button) ? $button : [];

$url = esc_url_raw($button['url'] ?? '');
$label = trim((string) ($button['title'] ?? ''));
$new_tab = ($button['target'] ?? '') === '_blank';

?>

<dialog
    id="hf-announcement"
    class="hf-announcement"
    aria-labelledby="hf-announcement-title"
    aria-describedby="hf-announcement-message"
>
    <form method="dialog" class="hf-announcement__dismiss">
        <button type="submit" class="hf-announcement__close" aria-label="Close announcement" autofocus>
            <span aria-hidden="true">&times;</span>
        </button>
    </form>

    <h4 id="hf-announcement-title"><?php echo esc_html($title); ?></h4>

    <p id="hf-announcement-message" class="hf-announcement__message"><?php echo esc_html($message); ?></p>

    <?php if ($url !== '' && $label !== '') : ?>
        <a class="btn btn-primary hf-announcement__button" href="<?php echo esc_url($url); ?>"
            <?php if ($new_tab) : ?>target="_blank" rel="noopener"<?php endif; ?>>
            <?php echo esc_html($label); ?>
        </a>
    <?php endif; ?>
</dialog>
