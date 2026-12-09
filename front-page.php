<?php
/**
 * Front Page Template — Minimal Swiss Editorial
 *
 * @package StitchAnimated
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wporg_url    = get_theme_mod( 'stitch_wporg_url', 'https://profiles.wordpress.org/wprashed/' );
$github_url   = get_theme_mod( 'stitch_github_url', 'https://github.com/wprashed' );
$page_contrib = stitch_get_page_cached( 'contributions' ) ?: stitch_get_page_cached( 'wp-contributions' );
$page_writing = stitch_get_page_cached( 'writing' ) ?: stitch_get_page_cached( 'articles' );
$page_contact = stitch_get_page_cached( 'contact' );

$contact_url  = $page_contact ? get_permalink( $page_contact ) : home_url( '/contact/' );
$contrib_url  = $page_contrib ? get_permalink( $page_contrib ) : home_url( '/contributions/' );
$articles_url = $page_writing ? get_permalink( $page_writing ) : home_url( '/writing/' );

$hero_eyebrow = get_theme_mod( 'stitch_hero_eyebrow', 'Core Contributor · AI & Automation · Product Management' );
$hero_title   = get_theme_mod( 'stitch_hero_title', 'Hi, I’m Rashed Hossain — <span class="text-primary-container italic font-serif">Software Engineer</span>, Tech Support Lead &amp; AI Specialist.' );
$hero_bio     = get_theme_mod( 'stitch_hero_bio', 'Over a decade building and scaling for the open web. Tech Support Lead at <strong class="text-on-surface font-medium">Ollyo &amp; Themeum</strong> (Tutor LMS), specializing in <strong class="text-on-surface font-medium">AI systems, workflow automation, product management, and data analysis</strong>. Contributing upstream to WordPress Core and architecting solutions that empower millions worldwide.' );

// Verified Upstream Metrics
$m1_val  = get_theme_mod( 'stitch_metric1_val', 'Millions' );
$m1_sub  = get_theme_mod( 'stitch_metric1_sub', 'Websites Powered' );
$m2_val  = get_theme_mod( 'stitch_metric2_val', '60+' );
$m2_sub  = get_theme_mod( 'stitch_metric2_sub', 'Plugins Built & Supported' );
$m3_val  = get_theme_mod( 'stitch_metric3_val', '4' );
$m3_sub  = get_theme_mod( 'stitch_metric3_sub', 'Core Releases Credited' );
$m4_val  = get_theme_mod( 'stitch_metric4_val', '13' );
$m4_sub  = get_theme_mod( 'stitch_metric4_sub', 'Verified WP.org Badges' );

// CTA Section
$cta_eyebrow = get_theme_mod( 'stitch_cta_eyebrow', 'Get in Touch' );
$cta_title   = get_theme_mod( 'stitch_cta_title', "Have a project or talk in mind?\nLet's connect." );
$cta_desc    = get_theme_mod( 'stitch_cta_desc', 'I’m always open to discussing WordPress architecture, open source contributions, WordCamp keynotes, or consulting.' );

$selected_work = array(
	array(
		'repo'   => 'WordPress/wordpress-develop',
		'title'  => 'WordPress Core',
		'desc'   => 'Upstream patches for block editor components, media routing, and platform stability across 6.9, 7.0, 7.1 & 7.2.',
		'status' => '30+ PRs Merged',
		'url'    => 'https://github.com/WordPress/wordpress-develop/pulls?q=author%3Awprashed',
	),
	array(
		'repo'   => 'WordPress/performance',
		'title'  => 'Performance Suite',
		'desc'   => 'Optimization Detective tag validation, ETag cache transient fixes, and View Transitions filter hooks.',
		'status' => '8 PRs Authored',
		'url'    => 'https://github.com/WordPress/performance/pulls?q=author%3Awprashed',
	),
	array(
		'repo'   => 'WordPress/gutenberg',
		'title'  => 'Gutenberg & DataViews',
		'desc'   => 'Dialog focus popover containment fixes and Field.sort TypeScript definitions in WordPress core UI.',
		'status' => 'Block Editor',
		'url'    => 'https://github.com/WordPress/gutenberg/pulls?q=author%3Awprashed',
	),
	array(
		'repo'   => 'themeum/tutor',
		'title'  => 'Tutor LMS Platform',
		'desc'   => 'Leading technical support operations and contributing to core architecture, multisite, and metadata security.',
		'status' => '100K+ Sites',
		'url'    => 'https://github.com/themeum/tutor',
	),
);
?>

<main class="relative z-10 flex-1 w-full bg-surface-container-lowest pt-0">
	<div class="flex flex-col w-full">

		<!-- =================================================================
		     SECTION 1: MINIMAL HERO
		     ================================================================= -->
		<section class="relative px-6 md:px-12 lg:px-16 py-16 md:py-24 bg-surface-container-lowest border-b border-outline-variant/40">
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center max-w-5xl mx-auto">

				<!-- Left Editorial Column -->
				<div class="lg:col-span-7 flex flex-col gap-6">
					<div class="inline-flex items-center gap-2.5 px-3 py-1 rounded-full bg-surface-container-low text-on-surface-variant font-label-code text-[11px] uppercase tracking-wider border border-outline-variant/40 self-start">
						<span class="relative flex h-1.5 w-1.5">
							<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
							<span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
						</span>
						<span><?php echo esc_html( $hero_eyebrow ); ?></span>
					</div>

					<h1 class="font-display text-[30px] sm:text-[36px] lg:text-[42px] text-on-surface leading-[1.14] tracking-[-0.025em] font-normal">
						<?php echo wp_kses_post( $hero_title ); ?>
					</h1>

					<p class="font-body-md text-[15.5px] sm:text-[16.5px] text-on-surface-variant leading-relaxed max-w-xl font-light">
						<?php echo wp_kses_post( $hero_bio ); ?>
					</p>

					<div class="flex flex-wrap items-center gap-3 pt-1">
						<a href="<?php echo esc_url( $contrib_url ); ?>" class="btn-magnetic inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-on-surface text-surface hover:bg-primary-container hover:text-white font-body-sm font-semibold transition-all shadow-sm group text-[13.5px]">
							<span>View Contributions</span>
							<span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform">arrow_outward</span>
						</a>
						<a href="<?php echo esc_url( $contact_url ); ?>" class="btn-magnetic inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface font-body-sm font-medium border border-outline-variant/50 transition-all text-[13.5px]">
							<span>Get in Touch</span>
							<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
						</a>
						<a href="<?php echo esc_url( $wporg_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-full text-on-surface-variant hover:text-on-surface font-label-code text-[12px] transition-colors">
							<svg class="w-3.5 h-3.5 text-[#0073aa]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.469 6.825c.84 1.537 1.318 3.3 1.318 5.175 0 3.979-2.156 7.456-5.363 9.325l3.295-9.527c.615-1.54.82-2.771.82-3.864 0-.405-.026-.78-.07-1.11m-7.981.105c.647-.03 1.232-.105 1.232-.105.582-.075.514-.93-.067-.899 0 0-1.755.135-2.88.135-1.064 0-2.85-.15-2.85-.15-.585-.03-.661.855-.075.885 0 0 .54.061 1.125.09l1.68 4.605-2.37 7.08L5.354 6.9c.649-.03 1.234-.1 1.234-.1.585-.075.516-.93-.065-.896 0 0-1.746.138-2.874.138-.2 0-.438-.008-.69-.015C4.911 3.15 8.235 1.215 12 1.215c2.809 0 5.365 1.072 7.286 2.833-.046-.003-.091-.009-.141-.009-1.06 0-1.812.923-1.812 1.914 0 .89.513 1.643 1.06 2.531.411.72.89 1.643.89 2.977 0 .915-.354 1.994-.821 3.479l-1.075 3.585-3.9-11.61.001.014zM12 22.784c-1.059 0-2.081-.153-3.048-.437l3.237-9.406 3.315 9.087c.024.053.05.101.078.149-1.12.393-2.325.609-3.582.609M1.211 12c0-1.564.336-3.05.935-4.39L7.29 21.709C3.694 19.96 1.212 16.271 1.211 12M12 0C5.385 0 0 5.385 0 12s5.385 12 12 12 12-5.385 12-12S18.615 0 12 0"/></svg>
							<span>.org/wprashed</span>
							<span class="material-symbols-outlined text-[14px]">north_east</span>
						</a>
					</div>
				</div>

				<!-- Right Clean Portrait Plate -->
				<div class="lg:col-span-5 flex justify-center lg:justify-end">
					<div class="relative w-full max-w-[330px] bg-surface-container-low/40 p-3 rounded-3xl border border-outline-variant/50 shadow-card-soft group">
						<div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-surface-container">
							<picture>
								<source type="image/webp" srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/images/rashed-hossain-400.webp' ); ?> 400w, <?php echo esc_url( get_template_directory_uri() . '/assets/images/rashed-hossain.webp' ); ?> 800w" sizes="(max-width: 640px) 300px, 330px">
								<img src="<?php echo esc_url( stitch_get_hero_avatar() ); ?>" alt="<?php echo esc_attr( get_theme_mod( 'stitch_brand_name', 'Rashed Hossain' ) ); ?>" class="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-[1.02]" width="400" height="400" fetchpriority="high" loading="eager" decoding="async">
							</picture>
						</div>
						<div class="flex items-center justify-between pt-3 px-1 font-label-code text-[11px] text-on-surface-variant">
							<span class="flex items-center gap-1.5">
								<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
								<span>Dhaka, BD</span>
							</span>
							<span class="live-dhaka-clock font-mono text-on-surface" data-clock-mode="short">UTC+6</span>
						</div>
					</div>
				</div>

			</div>
		</section>

		<!-- =================================================================
		     SECTION 2: QUIET IMPACT METRICS STRIP
		     ================================================================= -->
		<section class="px-6 md:px-12 lg:px-16 py-12 md:py-14 bg-surface-container-low/30 border-b border-outline-variant/40">
			<div class="max-w-5xl mx-auto">
				<div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6">
					<div>
						<div class="font-display text-3xl sm:text-4xl text-on-surface font-normal tracking-tight"><?php echo esc_html( $m1_val ); ?></div>
						<div class="font-label-code text-[11.5px] text-on-surface-variant mt-1"><?php echo esc_html( $m1_sub ); ?></div>
					</div>
					<div>
						<div class="font-display text-3xl sm:text-4xl text-on-surface font-normal tracking-tight" data-counter-target="60" data-counter-suffix="+"><?php echo esc_html( $m2_val ); ?></div>
						<div class="font-label-code text-[11.5px] text-on-surface-variant mt-1"><?php echo esc_html( $m2_sub ); ?></div>
					</div>
					<div>
						<div class="font-display text-3xl sm:text-4xl text-on-surface font-normal tracking-tight" data-counter-target="4"><?php echo esc_html( $m3_val ); ?></div>
						<div class="font-label-code text-[11.5px] text-on-surface-variant mt-1"><?php echo esc_html( $m3_sub ); ?></div>
					</div>
					<div>
						<div class="font-display text-3xl sm:text-4xl text-on-surface font-normal tracking-tight" data-counter-target="13"><?php echo esc_html( $m4_val ); ?></div>
						<div class="font-label-code text-[11.5px] text-on-surface-variant mt-1"><?php echo esc_html( $m4_sub ); ?></div>
					</div>
				</div>
				<div class="mt-6 pt-5 border-t border-outline-variant/30 flex flex-wrap items-center justify-between gap-3 font-label-code text-[11.5px] text-on-surface-variant">
					<span>WP.org: 234 contributions in the last 12 months (72% Core &bull; 18% Community &bull; 9% Meta)</span>
					<a href="<?php echo esc_url( $wporg_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-on-surface hover:text-primary transition-colors inline-flex items-center gap-1">
						<span>profiles.wordpress.org/wprashed</span>
						<span class="material-symbols-outlined text-[14px]">north_east</span>
					</a>
				</div>
			</div>
		</section>

		<!-- =================================================================
		     SECTION 3: SELECTED OPEN-SOURCE WORK
		     ================================================================= -->
		<section class="px-6 md:px-12 lg:px-16 py-16 md:py-20 bg-surface-container-lowest border-b border-outline-variant/40">
			<div class="max-w-5xl mx-auto flex flex-col gap-8">

				<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
					<div>
						<span class="font-label-code text-[11px] uppercase tracking-widest text-outline block mb-1.5">Open Source</span>
						<h2 class="font-display text-2xl sm:text-3xl text-on-surface font-normal tracking-tight">
							Selected Repositories &amp; Core Work
						</h2>
					</div>
					<a href="<?php echo esc_url( $contrib_url ); ?>" class="font-label-code text-[12px] text-on-surface-variant hover:text-primary transition-colors inline-flex items-center gap-1 group">
						<span>Full contribution ledger</span>
						<span class="material-symbols-outlined text-[15px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
					</a>
				</div>

				<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
					<?php foreach ( $selected_work as $item ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="group p-6 rounded-2xl bg-surface-container-low/30 hover:bg-surface-container-low/70 border border-outline-variant/40 hover:border-outline-variant/80 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-4">
							<div>
								<div class="flex items-center justify-between gap-2 mb-3">
									<span class="font-mono text-[11px] text-outline"><?php echo esc_html( $item['repo'] ); ?></span>
									<span class="material-symbols-outlined text-[15px] text-outline group-hover:text-primary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform">north_east</span>
								</div>
								<h3 class="font-display text-xl text-on-surface font-normal group-hover:text-primary transition-colors mb-1.5">
									<?php echo esc_html( $item['title'] ); ?>
								</h3>
								<p class="font-body-sm text-[13.5px] text-on-surface-variant leading-relaxed">
									<?php echo esc_html( $item['desc'] ); ?>
								</p>
							</div>
							<div class="pt-3 border-t border-outline-variant/30 flex items-center justify-between">
								<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-mono text-[11px] border border-outline-variant/40">
									<?php echo esc_html( $item['status'] ); ?>
								</span>
								<span class="font-mono text-[11px] text-outline group-hover:text-on-surface transition-colors">Inspect &rarr;</span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>

				<div class="flex flex-wrap items-center justify-between gap-3 pt-2 font-label-code text-[11.5px] text-on-surface-variant">
					<span>Also on WordPress.org: 200+ Photos &bull; 10,000+ Strings Translated &bull; Events Code &bull; Credits Mentor &bull; WordCamp Organizer</span>
					<a href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-on-surface hover:text-primary transition-colors inline-flex items-center gap-1">
						<span>github.com/wprashed</span>
						<span class="material-symbols-outlined text-[14px]">north_east</span>
					</a>
				</div>

			</div>
		</section>

		<!-- =================================================================
		     SECTION 4: LATEST WRITING (MINIMAL EDITORIAL LIST)
		     ================================================================= -->
		<section class="px-6 md:px-12 lg:px-16 py-16 md:py-20 bg-surface-container-lowest border-b border-outline-variant/40">
			<div class="max-w-5xl mx-auto flex flex-col gap-8">

				<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
					<div>
						<span class="font-label-code text-[11px] uppercase tracking-widest text-outline block mb-1.5">Writing</span>
						<h2 class="font-display text-2xl sm:text-3xl text-on-surface font-normal tracking-tight">
							Recent Articles
						</h2>
					</div>
					<a href="<?php echo esc_url( $articles_url ); ?>" class="font-label-code text-[12px] text-on-surface-variant hover:text-primary transition-colors inline-flex items-center gap-1 group">
						<span>All articles</span>
						<span class="material-symbols-outlined text-[15px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
					</a>
				</div>

				<?php
				$recent_posts = new WP_Query(
					array(
						'posts_per_page'         => 3,
						'post_status'            => 'publish',
						'ignore_sticky_posts'    => true,
						'no_found_rows'          => true,
						'update_post_meta_cache' => false,
						'update_post_term_cache' => true,
					)
				);

				if ( $recent_posts->have_posts() ) :
					?>
					<div class="divide-y divide-outline-variant/40 border-y border-outline-variant/40">
						<?php
						while ( $recent_posts->have_posts() ) :
							$recent_posts->the_post();
							$cats     = get_the_category();
							$cat_name = ! empty( $cats ) ? $cats[0]->name : 'Engineering';
							?>
							<article class="group py-5">
								<a href="<?php the_permalink(); ?>" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
									<div class="flex flex-col gap-1">
										<div class="flex items-center gap-2.5 font-mono text-[11px] text-outline">
											<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
											<span>&bull;</span>
											<span><?php echo esc_html( $cat_name ); ?></span>
											<span>&bull;</span>
											<span><?php echo esc_html( stitch_get_reading_time( get_the_ID() ) ); ?> min read</span>
										</div>
										<h3 class="font-display text-lg sm:text-xl text-on-surface font-normal group-hover:text-primary transition-colors">
											<?php the_title(); ?>
										</h3>
									</div>
									<span class="material-symbols-outlined text-[18px] text-outline group-hover:text-primary group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform shrink-0 hidden sm:inline-block">north_east</span>
								</a>
							</article>
						<?php endwhile; ?>
					</div>
					<?php
					wp_reset_postdata();
				else :
					?>
					<p class="font-body-sm text-on-surface-variant py-6 border-y border-outline-variant/40">No articles published yet.</p>
				<?php endif; ?>

			</div>
		</section>

		<!-- =================================================================
		     SECTION 5: QUIET DIRECT ENGAGEMENT
		     ================================================================= -->
		<section class="px-6 md:px-12 lg:px-16 py-16 md:py-20 bg-surface-container-lowest">
			<div class="max-w-5xl mx-auto p-8 sm:p-10 md:p-12 rounded-3xl bg-surface-container-low/50 border border-outline-variant/50 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
				<div class="max-w-lg">
					<span class="font-label-code text-[11px] uppercase tracking-widest text-outline block mb-2"><?php echo esc_html( $cta_eyebrow ); ?></span>
					<h2 class="font-display text-2xl sm:text-3xl text-on-surface font-normal leading-tight mb-2.5">
						<?php echo nl2br( esc_html( $cta_title ) ); ?>
					</h2>
					<p class="font-body-sm text-[14px] text-on-surface-variant leading-relaxed">
						<?php echo wp_kses_post( $cta_desc ); ?>
					</p>
				</div>

				<div class="flex flex-wrap items-center gap-3 shrink-0">
					<a href="<?php echo esc_url( $contact_url ); ?>" class="btn-magnetic inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-on-surface text-surface hover:bg-primary-container hover:text-white font-body-sm text-[13.5px] font-semibold transition-all shadow-sm group">
						<span>Start a Conversation</span>
						<span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
					</a>
					<button type="button" data-copy-email="<?php echo esc_attr( get_theme_mod( 'stitch_contact_email', 'wprashed@icloud.com' ) ); ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-code text-[12px] border border-outline-variant/50 transition-all cursor-pointer" title="Copy Email">
						<span class="material-symbols-outlined text-[15px]">content_copy</span>
						<span>Copy Email</span>
					</button>
				</div>
			</div>
		</section>

	</div>
</main>

<?php
get_footer();
