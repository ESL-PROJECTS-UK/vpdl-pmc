<?php
/*
Template Name: Front Page
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand    = vpdl_pmc_brand_info();
$pulse    = vpdl_pmc_pulse_urls();
$img_base = get_stylesheet_directory_uri() . '/assets/img/';
$logo_url = $img_base . 'logo.png';

$kpis = array(
	array( 'val' => 'RIBA 0–6', 'label' => 'Stage Governance' ),
	array( 'val' => '100%', 'label' => 'Digital Hold-Point Logs' ),
	array( 'val' => 'No VAT', 'label' => 'Transparent Fixed Pricing' ),
	array( 'val' => 'Pulse', 'label' => 'Live Estimate Downloads' ),
);

$scopes = array(
	'Tender Review',
	'Site Hold-Point Audits',
	'Cost & Variation Control',
	'Full Contract Admin',
);

$riba_steps = array(
	array( 'STAGE 0–2', 'Brief & Tender Scope', 'Align drawings, contractor quotes, programme milestones, and risk register.' ),
	array( 'STAGE 3–4', 'Pre-Construction Setup', 'Verify technical packs, RFIs, procurement schedules, and inspection dates.' ),
	array( 'STAGE 5', 'Site Control & Audits', 'Monitor works on-site against approved planning and structural packages.' ),
	array( 'STAGE 6', 'Handover in Pulse', 'Close snags, certify completion, and download estimates & reports in Pulse.' ),
);

$default_estimate_url = add_query_arg( 'scope', rawurlencode( $scopes[0] ), $pulse['estimate'] );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<div class="pmc-topbar">
		<div class="pmc-wrap pmc-topbar-inner">
			<span><?php echo esc_html( $brand['host'] ); ?> · <?php echo esc_html( $brand['vat_note'] ); ?></span>
			<span>
				<a href="<?php echo esc_url( $brand['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $brand['phone'] ); ?></a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</div>

	<header class="pmc-header">
		<div class="pmc-wrap pmc-nav-inner">
			<a class="pmc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="VPDL Logo">
				<?php endif; ?>
				<span class="pmc-brand-tag"><?php echo esc_html( $brand['code'] ); ?></span>
			</a>
			<div class="pmc-actions">
				<a class="pmc-btn pmc-btn-ghost" href="<?php echo esc_url( $pulse['expert'] ); ?>">Speak to Expert</a>
				<a class="pmc-btn pmc-btn-ghost" href="<?php echo esc_url( $pulse['contact'] ); ?>">Contact Us</a>
				<a class="pmc-btn pmc-btn-primary" id="pmcHeaderEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Estimate in 60s</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Executive Hero & KPI Ribbon -->
		<section class="pmc-hero">
			<div class="pmc-wrap">
				<div class="pmc-hero-grid">
					<div>
						<span class="pmc-kicker">Project Management &amp; Control · <?php echo esc_html( $brand['vat_note'] ); ?></span>
						<h1>Structured <span>delivery control</span> from tender to handover.</h1>
						<p class="pmc-lead">Independent tender vetting, programme governance, hold-point site audits, and cost control across residential and commercial UK projects — connected to Pulse.</p>
						<div class="pmc-actions">
							<a class="pmc-btn pmc-btn-primary" href="<?php echo esc_url( $pulse['expert'] ); ?>">Speak to Expert</a>
							<a class="pmc-btn pmc-btn-dark" id="pmcHeroEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Estimate in 60s</a>
							<a class="pmc-btn pmc-btn-ghost" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard</a>
						</div>
					</div>
					<div class="pmc-hero-media">
						<img src="<?php echo esc_url( $img_base . '11.jpg' ); ?>" alt="VPDL Project Management and Site Control">
					</div>
				</div>

				<div class="pmc-kpi-ribbon">
					<?php foreach ( $kpis as $kpi ) : ?>
						<div class="pmc-kpi-card">
							<strong><?php echo esc_html( $kpi['val'] ); ?></strong>
							<small><?php echo esc_html( $kpi['label'] ); ?></small>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Section 2: RIBA Timeline, Scope Selector & Hold-Point Audits -->
		<section class="pmc-section">
			<div class="pmc-wrap">
				<div class="pmc-section-head">
					<h2>Select Your Management Scope</h2>
					<p>Choose your governance package below to start a 60-second estimate inside Pulse.</p>
				</div>

				<div class="pmc-scope-tabs" role="group" aria-label="PMC scope selector">
					<?php foreach ( $scopes as $idx => $scope ) : ?>
						<button
							type="button"
							class="pmc-scope-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>"
							data-estimate-url="<?php echo esc_url( add_query_arg( 'scope', rawurlencode( $scope ), $pulse['estimate'] ) ); ?>"
						>
							<?php echo esc_html( $scope ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="pmc-riba-grid">
					<?php foreach ( $riba_steps as $step ) : ?>
						<article class="pmc-riba-card">
							<small><?php echo esc_html( $step[0] ); ?></small>
							<h3><?php echo esc_html( $step[1] ); ?></h3>
							<p><?php echo esc_html( $step[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="pmc-audit-grid">
					<a class="pmc-audit-card" href="<?php echo esc_url( $pulse['estimate'] ); ?>">
						<img src="<?php echo esc_url( $img_base . '3.jpg' ); ?>" alt="Site Coordination and Programme Review">
						<div class="pmc-audit-body">
							<small>Tender &amp; Programme Control</small>
							<h4>Contractor Quote &amp; Schedule Vetting</h4>
							<p>Open a 60-second estimate via Pulse login to protect your build budget and timeline.</p>
						</div>
					</a>
					<a class="pmc-audit-card" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">
						<img src="<?php echo esc_url( $img_base . '6.jpg' ); ?>" alt="Completed Extension Handover">
						<div class="pmc-audit-body">
							<small>Pulse Customer Access</small>
							<h4>Read &amp; Download Estimates</h4>
							<p>Access your customer dashboard to review milestone reports, variations, and PDF downloads.</p>
						</div>
					</a>
				</div>
			</div>
		</section>

		<!-- Section 3: Pulse Customer Dashboard Band -->
		<section class="pmc-cta-section">
			<div class="pmc-wrap">
				<div class="pmc-cta-band">
					<div>
						<span class="pmc-kicker pmc-kicker-light">Pulse Customer Portal</span>
						<h2>Manage your build &amp; download estimates.</h2>
						<p>Log in to Pulse for live tracking and PDF downloads, or contact <?php echo esc_html( $brand['email'] ); ?> / WhatsApp <?php echo esc_html( $brand['phone'] ); ?>.</p>
					</div>
					<div class="pmc-actions">
						<a class="pmc-btn pmc-btn-primary" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard ↗</a>
						<a class="pmc-btn pmc-btn-ghost" href="<?php echo esc_url( $brand['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp Desk</a>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="pmc-footer">
		<div class="pmc-wrap pmc-topbar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VPDL · <?php echo esc_html( $brand['host'] ); ?> · Registered in England · <?php echo esc_html( $brand['vat_note'] ); ?></span>
			<span class="pmc-footer-links">
				<a href="<?php echo esc_url( $brand['main_site'] ); ?>">Main Site</a>
				·
				<a href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard</a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</footer>

	<script>
	(function() {
		var btns = document.querySelectorAll('.pmc-scope-btn');
		var hBtn = document.getElementById('pmcHeaderEstimateBtn');
		var heroBtn = document.getElementById('pmcHeroEstimateBtn');

		function updateEstimateUrls(url) {
			if (!url) return;
			if (hBtn) hBtn.setAttribute('href', url);
			if (heroBtn) heroBtn.setAttribute('href', url);
		}

		var activeBtn = document.querySelector('.pmc-scope-btn.is-active');
		if (activeBtn) {
			updateEstimateUrls(activeBtn.getAttribute('data-estimate-url'));
		}

		btns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				btns.forEach(function(b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				updateEstimateUrls(btn.getAttribute('data-estimate-url'));
			});
		});
	})();
	</script>

<?php wp_footer(); ?>
</body>
</html>