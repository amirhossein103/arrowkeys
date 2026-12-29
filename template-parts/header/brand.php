<?php

declare(strict_types=1);

$variant = isset($args['variant'])
        ? sanitize_key($args['variant'])
        : 'default';

$text_class = $variant === 'inverse'
        ? 'text-white'
        : 'text-ink';

?>

<a
        href="<?php echo esc_url(home_url('/')); ?>"
        class="inline-flex shrink-0 items-center gap-2.5"
        aria-label="<?php esc_attr_e('ArrowKeys - صفحه اصلی', 'arrowkeys'); ?>"
>
    <img src="<?php echo THEME_URL;?>/assets/static/images/logo.png" width="40" height="40" alt="<?php esc_attr_e('ArrowKeys - صفحه اصلی', 'arrowkeys'); ?>">
</a>