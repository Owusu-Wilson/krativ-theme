<?php
/**
 * Team Member Detail Page
 * Looks up a single team member from Site Settings → Team by slug.
 * URL pattern: /team/{member-slug}/
 *
 * Uses the site's shared dark section header with the member's name and a
 * back button, then the portrait on the left with details flowing on the right.
 */
$member_slug = get_query_var('team_member');
$member      = teg_team_member($member_slug);

if (!$member) {
    wp_redirect(teg_team_url());
    exit;
}

status_header(200);

$photo      = $member['photo'] ?? null;
$src        = is_array($photo) ? ($photo['url'] ?? '') : (string) $photo;
$alt        = is_array($photo) ? ($photo['alt'] ?? $member['name']) : ($member['name'] ?? '');
$name       = $member['name'] ?? '';
$role       = $member['title'] ?? '';
$department = $member['department'] ?? '';
$bio        = $member['bio'] ?? '';
$socials    = array_filter([
    'linkedin' => $member['linkedin'] ?? '',
    'twitter'  => $member['twitter'] ?? '',
    'email'    => !empty($member['email']) ? 'mailto:' . $member['email'] : '',
]);

get_header();

get_template_part('template-parts/page-hero', null, [
    'title'      => $name,
    'eyebrow'    => '',
    'subtitle'   => '',
    'image'      => '',
    'back_url'   => teg_team_url(),
    'back_label' => __('Back to Team', 'krativ'),
]);
?>

<!-- ============================================================
     PROFILE — photo on the left, details flowing from the right
     ============================================================ -->
<section class="bg-paper">
    <div class="mx-auto max-w-container-wide px-5 py-16 md:px-8 md:py-20">

        <div class="grid gap-10 lg:grid-cols-[1fr_2fr] lg:items-start">

            <!-- Left: portrait -->
            <div class="group" data-aos="fade-right">
                <div class="relative aspect-[3/4] overflow-hidden bg-paper-soft">
                    <?php if ($src): ?>
                        <img src="<?= esc_url($src) ?>"
                             alt="<?= esc_attr($alt) ?>"
                             class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                             loading="eager" />
                    <?php else: ?>
                        <div class="grid h-full w-full place-items-center bg-paper-soft text-8xl font-bold text-accent/30">
                            <?= esc_html(mb_strtoupper(mb_substr($name, 0, 1))) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Social overlay, matching the cards on the Our Team page -->
                    <?php if (!empty($socials)): ?>
                        <div class="absolute bottom-4 right-4" x-data="{ open: false }" @mouseleave="open = false">
                            <button @mouseenter="open = true"
                                    @click.stop="open = !open"
                                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-primary-dark shadow transition-all hover:bg-accent hover:text-white"
                                    aria-label="<?= esc_attr__('Social links', 'krativ') ?>">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak x-transition
                                 class="absolute bottom-12 right-0 flex flex-col gap-1.5 rounded-xl bg-white p-2 shadow-popover ring-1 ring-black/5">
                                <?php foreach ($socials as $network => $url): ?>
                                    <a href="<?= esc_url($url) ?>"
                                       target="<?= $network !== 'email' ? '_blank' : '_self' ?>"
                                       rel="noopener noreferrer"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-muted transition-colors hover:bg-paper-soft hover:text-accent"
                                       aria-label="<?= esc_attr(ucfirst($network)) ?>">
                                        <?= \Krativ\Helpers\TeamIcons::get($network) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: details flowing below the header -->
            <div data-aos="fade-left" data-aos-delay="100">

                <!-- Role & affiliation as a labelled profile panel -->
                <?php if ($role || $department): ?>
                    <dl class="grid gap-6 border-l-2 border-accent bg-paper-soft p-6 sm:grid-cols-2 sm:gap-8 sm:p-8">
                        <?php if ($role): ?>
                            <div>
                                <dt class="mb-2 text-[11px] font-bold uppercase tracking-[0.18em] text-muted"><?php _e('Position', 'krativ'); ?></dt>
                                <dd class="text-base font-semibold leading-snug text-primary-dark"><?= esc_html($role) ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if ($department): ?>
                            <div>
                                <dt class="mb-2 text-[11px] font-bold uppercase tracking-[0.18em] text-muted"><?php _e('Affiliation', 'krativ'); ?></dt>
                                <dd class="text-base font-semibold leading-snug text-primary-dark"><?= esc_html($department) ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                <?php endif; ?>

                <!-- About — section label matches the Our Team page -->
                <?php if ($bio): ?>
                    <div class="mt-12">
                        <div class="mb-5 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-accent"></span>
                            <span class="text-sm font-semibold text-muted"><?php _e('About', 'krativ'); ?></span>
                        </div>
                        <div class="prose prose-lg max-w-none leading-relaxed text-ink">
                            <?= wp_kses_post($bio) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Connect -->
                <?php if (!empty($socials)): ?>
                    <div class="mt-12 border-t border-line pt-8">
                        <p class="mb-4 text-sm font-semibold text-muted"><?php _e('Connect', 'krativ'); ?></p>
                        <div class="flex flex-wrap items-center gap-3">
                            <?php foreach ($socials as $network => $url): ?>
                                <a href="<?= esc_url($url) ?>"
                                   target="<?= $network !== 'email' ? '_blank' : '_self' ?>"
                                   rel="noopener noreferrer"
                                   class="flex h-11 w-11 items-center justify-center rounded-full border border-line text-muted transition-colors hover:border-accent hover:text-accent"
                                   aria-label="<?= esc_attr(ucfirst($network)) ?>">
                                    <?= \Krativ\Helpers\TeamIcons::get($network) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     JOIN US CTA — same block as the Our Team page
     ============================================================ -->
<section class="bg-navy text-white">
    <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
        <div class="flex flex-col items-center gap-8 text-center md:flex-row md:justify-between md:text-left" data-aos="fade-up">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-white/60"><?php _e('Start your Project', 'krativ'); ?></p>
                <h2 class="mt-3 text-3xl font-bold leading-tight md:text-4xl">
                    <?php _e('Want to build something great with us?', 'krativ'); ?>
                </h2>
                <p class="mt-3 max-w-xl text-white/70">
                    <?php _e("We're always ready to bring your dreams into an engineered reality.", 'krativ'); ?>
                </p>
            </div>
            <?php \Krativ\Helpers\Components::button([
                'url'     => home_url('/contact'),
                'label'   => __('Get in touch', 'krativ'),
                'variant' => 'light',
                'icon'    => 'arrow-right',
            ]); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
