<?php

declare(strict_types=1);

?>

<a
	href="<?php echo esc_url(home_url('/')); ?>"
	class="inline-flex shrink-0 items-center gap-2.5"
	aria-label="<?php esc_attr_e('ArrowKeys - صفحه اصلی', 'arrowkeys'); ?>"
>
	<svg
		xmlns="http://www.w3.org/2000/svg"
		viewBox="0 0 64 64"
		class="h-10 w-10 shrink-0"
		fill="none"
		aria-hidden="true"
		focusable="false"
	>
		<!-- Up -->
		<path
			d="M32 4 L46 18 H38 V28 H26 V18 H18 Z"
			fill="#60B5FF"
		/>

		<!-- Right -->
		<path
			d="M60 32 L46 46 V38 H36 V26 H46 V18 Z"
			fill="#F79D65"
		/>

		<!-- Down -->
		<path
			d="M32 60 L18 46 H26 V36 H38 V46 H46 Z"
			fill="#F35252"
		/>

		<!-- Left -->
		<path
			d="M4 32 L18 18 V26 H28 V38 H18 V46 Z"
			fill="#5EF2D5"
		/>
	</svg>

	<span
		class="text-[21px] font-extrabold tracking-tight text-ink"
		dir="ltr"
	>
        ArrowKeys<span class="text-brand-coral">.</span>
    </span>
</a>