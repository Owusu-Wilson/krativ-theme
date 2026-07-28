<?php
/**
 * Team page. Auto-used for the page with slug "team".
 * Team leaders are pulled from the "Team Members" repeater in Site Settings.
 */
get_header();

get_template_part('template-parts/page-hero', null, [
  'eyebrow'  => __('Our Team', 'krativ'),
  'title'    => __('The people behind TEG Ghana', 'krativ'),
  'subtitle' => __('A multidisciplinary team designing, engineering, and installing light gauge steel across Ghana.', 'krativ'),
  'image'    => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=2000&q=80',
]);
?>

<!-- ============================ PEOPLE WE WORK WITH ============================ -->
<?php
$partners = [
  ['Architects', 'Collaborating on elegant, buildable designs from concept to detail.', 'M12 3l9 6-9 6-9-6 9-6zm0 12l9-6M3 9l9 6'],
  ['Builders &amp; Contractors', 'Partnering on site to deliver structures on schedule and to spec.', 'M3 21V8l9-5 9 5v13M9 21v-6h6v6'],
  ['Design Engineers', 'Engineering load-bearing light gauge steel to recognised standards.', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
  ['Installers &amp; Fabricators', 'Precise fabrication and installation for a clean, durable finish.', 'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085'],
];
?>
<section class="bg-paper">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
    <div class="mx-auto mb-12 max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-semibold text-muted"><?php _e('People We Work With', 'krativ'); ?></span>
      </div>
      <h2 class="text-4xl font-bold text-primary-dark md:text-5xl">
        <?php _e('Building', 'krativ'); ?> <span class="gradient-text"><?php _e('together', 'krativ'); ?></span>
      </h2>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($partners as $i => $p): ?>
        <div class="rounded-2xl bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div class="mb-6 grid h-12 w-12 place-items-center rounded-xl bg-accent-teal/10 text-accent">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?= esc_attr($p[2]) ?>" /></svg>
          </div>
          <h3 class="text-lg font-bold text-primary-dark"><?= wp_kses($p[0], []) ?></h3>
          <p class="mt-2 text-sm leading-relaxed text-muted"><?= wp_kses($p[1], []) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================ TEAM LEADERS ============================ -->
<?php $team = get_field('team_members', 'option'); ?>
<section class="bg-accent-teal/10">
  <div class="mx-auto max-w-container-wide px-5 py-20 md:px-8 md:py-24">
    <div class="mx-auto mb-12 max-w-2xl text-center" data-aos="fade-up">
      <div class="mb-4 flex items-center justify-center gap-2">
        <span class="h-2 w-2 rounded-full bg-accent-cyan"></span>
        <span class="text-sm font-semibold text-muted"><?php _e('Team Leaders', 'krativ'); ?></span>
      </div>
      <h2 class="text-4xl font-bold text-primary-dark md:text-5xl">
        <?php _e('Meet the', 'krativ'); ?> <span class="gradient-text"><?php _e('leadership team', 'krativ'); ?></span>
      </h2>
    </div>

    <?php if (!empty($team)): ?>
      <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($team as $i => $member):
          $photo = $member['photo'] ?? '';
          $name  = $member['name'] ?? '';
          $role  = $member['title'] ?? '';
        ?>
          <article class="group overflow-hidden rounded-2xl bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 100 ?>">
            <div class="aspect-[4/5] overflow-hidden bg-navy">
              <?php if ($photo): ?>
                <img src="<?= esc_url($photo) ?>" alt="<?= esc_attr($name) ?>" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" />
              <?php else: ?>
                <div class="grid h-full w-full place-items-center text-4xl font-bold text-white/40"><?= esc_html(mb_substr($name, 0, 1)) ?></div>
              <?php endif; ?>
            </div>
            <div class="p-6 text-center">
              <h3 class="text-lg font-bold text-primary-dark"><?= esc_html($name) ?></h3>
              <?php if ($role): ?>
                <p class="mt-1 text-sm font-medium text-accent"><?= esc_html($role) ?></p>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-center text-muted">
        <?php _e('Team members will appear here once added in Site Settings → Team Members.', 'krativ'); ?>
      </p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
