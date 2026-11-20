<?php
/**
 * Template Name: Our Team
 * Our Team page. Assign this template to any page with slug "team".
 * Team members are managed via Krativ → Team Members in the WP admin.
 */
get_header();

get_template_part('template-parts/page-hero', null, [
    'page_slug' => 'team',
    'eyebrow'   => __('Our Team', 'krativ'),
    'title'     => __('The people behind TEG Ghana', 'krativ'),
    'subtitle'  => __('A multidisciplinary team designing, engineering, and installing light gauge steel across Ghana.', 'krativ'),
    'image'     => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=2000&q=80',
]);

// Pull all team data from options
$headline = get_field('team_count_headline', 'option') ?: __('One', 'krativ');
$tagline  = get_field('team_count_tagline', 'option') ?: __('United team. Shared mission.', 'krativ');
$team     = get_field('team_members', 'option') ?: [];
?>

<!-- ============================================================
     TEAM GRID
     The stat text occupies the first row on its own; all member
     cards then flow from the next row, three per row on desktop.
     ============================================================ -->
<section class="bg-paper">
    <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-28">

        <div class="grid grid-cols-1 gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 lg:items-start">

            <!-- First row: big headline + tagline side by side, full width -->
            <div class="flex flex-col justify-center sm:col-span-2 lg:col-span-3" data-aos="fade-right">
                <div class="flex flex-col items-start gap-4 md:flex-row md:items-center md:gap-10">
                    <p class="shrink-0 text-[clamp(5rem,12vw,9rem)] font-extrabold leading-none tracking-tight"
                       style="-webkit-text-stroke: 2px var(--color-accent); color: transparent;">
                        <?= esc_html($headline) ?>
                    </p>
                    <h2 class="max-w-md text-3xl font-bold leading-tight text-primary-dark md:text-4xl">
                        <?= esc_html($tagline) ?>
                    </h2>
                </div>
            </div>

            <!-- Remaining grid items: every team member -->
            <?php foreach ($team as $i => $member):
                $photo   = $member['photo'] ?? null;
                $src     = is_array($photo) ? ($photo['url'] ?? '') : (string) $photo;
                $alt     = is_array($photo) ? ($photo['alt'] ?? $member['name']) : ($member['name'] ?? '');
                $name    = $member['name'] ?? '';
                $role    = $member['title'] ?? '';
                $member_url = teg_team_member_url($name);
                $socials = array_filter([
                    'linkedin' => $member['linkedin'] ?? '',
                    'twitter'  => $member['twitter'] ?? '',
                    'email'    => !empty($member['email']) ? 'mailto:' . $member['email'] : '',
                ]);
            ?>
                <div class="group flex flex-col" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                    <!-- Photo block -->
                    <div class="relative aspect-[3/4] overflow-hidden bg-paper-soft">
                        <a href="<?= esc_url($member_url) ?>" class="block h-full w-full" aria-label="<?= esc_attr(sprintf(__('View %s profile', 'krativ'), $name)) ?>">
                            <?php if ($src): ?>
                                <img src="<?= esc_url($src) ?>"
                                     alt="<?= esc_attr($alt) ?>"
                                     class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                                     loading="lazy" />
                            <?php else: ?>
                                <div class="grid h-full w-full place-items-center bg-paper-soft text-5xl font-bold text-accent/30">
                                    <?= esc_html(mb_strtoupper(mb_substr($name, 0, 1))) ?>
                                </div>
                            <?php endif; ?>
                        </a>

                        <!-- Share / social overlay icon -->
                        <?php if (!empty($socials)): ?>
                            <div class="absolute bottom-3 right-3"
                                 x-data="{ open: false }" @mouseleave="open = false">
                                <button @mouseenter="open = true"
                                        @click="open = !open"
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-primary-dark shadow transition-all hover:bg-accent hover:text-white"
                                        aria-label="<?= esc_attr__('Social links', 'krativ') ?>">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                    </svg>
                                </button>
                                <div x-show="open" x-cloak x-transition
                                     class="absolute bottom-10 right-0 flex flex-col gap-1.5 rounded-xl bg-white p-2 shadow-popover ring-1 ring-black/5">
                                    <?php foreach ($socials as $network => $url): ?>
                                        <a href="<?= esc_url($url) ?>"
                                           target="<?= $network !== 'email' ? '_blank' : '_self' ?>"
                                           rel="noopener noreferrer"
                                           class="flex h-7 w-7 items-center justify-center rounded-lg text-muted transition-colors hover:bg-paper-soft hover:text-accent"
                                           aria-label="<?= esc_attr(ucfirst($network)) ?>">
                                            <?= \Krativ\Helpers\TeamIcons::get($network) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="absolute bottom-3 right-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-primary-dark shadow opacity-60">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Name + role (below the photo, no card border) -->
                    <div class="pt-4 text-center">
                        <?php if ($role): ?>
                            <p class="text-xs font-semibold uppercase tracking-widest text-accent"><?= esc_html($role) ?></p>
                        <?php endif; ?>
                        <h3 class="mt-1 text-lg font-bold text-primary-dark">
                            <a href="<?= esc_url($member_url) ?>" class="transition-colors hover:text-accent"><?= esc_html($name) ?></a>
                        </h3>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($team)): ?>
            <p class="mt-10 text-center text-muted">
                <?php _e('Team members will appear here once added in Krativ → Team Members.', 'krativ'); ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     PEOPLE WE WORK WITH
     ============================================================ -->
<?php
$partners = [
    [
        'title' => __('Architects', 'krativ'),
        'desc'  => __('Collaborating on elegant, buildable designs from concept to detail.', 'krativ'),
        'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=800&q=80',
    ],
    [
        'title' => __('Builders &amp; Contractors', 'krativ'),
        'desc'  => __('Partnering on site to deliver structures on schedule and to spec.', 'krativ'),
        'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&q=80',
    ],
    [
        'title' => __('Design Engineers', 'krativ'),
        'desc'  => __('Engineering load-bearing light gauge steel to recognised standards.', 'krativ'),
        'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800&q=80',
    ],
    [
        'title' => __('Installers &amp; Fabricators', 'krativ'),
        'desc'  => __('Precise fabrication and installation for a clean, durable finish.', 'krativ'),
        'image' => 'https://images.unsplash.com/photo-1565008447742-97f6f38c985c?w=800&q=80',
    ],
];
?>
<section style="background-color: #e8f2f5;">
    <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
        <div class="mb-12" data-aos="fade-up">
            <p class="mb-4 text-sm font-semibold uppercase tracking-widest text-muted"><?php _e('People We Work With', 'krativ'); ?></p>
            <h2 class="text-4xl font-bold text-primary-dark md:text-5xl">
                <?php _e('Building', 'krativ'); ?>
                <span style="color: #4a130f;"><?php _e('together', 'krativ'); ?></span>
            </h2>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($partners as $i => $p): ?>
                <div class="group relative overflow-hidden"
                     data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">

                    <!-- Background image -->
                    <div class="absolute inset-0">
                        <img src="<?= esc_url($p['image']) ?>"
                             alt="<?= esc_attr(wp_strip_all_tags($p['title'])) ?>"
                             class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                             loading="lazy" />
                        <!-- Dark overlay -->
                        <div class="absolute inset-0 bg-black/60 transition-opacity duration-300 group-hover:bg-black/70"></div>
                    </div>

                    <!-- Content -->
                    <div class="relative z-10 flex h-72 flex-col justify-end p-7">
                        <h3 class="text-xl font-bold text-white"><?= wp_kses($p['title'], []) ?></h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/75"><?= wp_kses($p['desc'], []) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     JOIN US CTA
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
