<?php get_header();
$projects = new WP_Query( array(
	'post_type'      => 'project',
	'posts_per_page' => 12,
	'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
) );
$skills = array_filter( array_map( 'trim', explode( "\n", vp( 'skills' ) ) ) );
$about  = array_filter( array_map( 'trim', preg_split( '/\n\s*\n/', vp( 'about' ) ) ) );
$email  = vp( 'email' );
?>
<main id="main">

<section class="hero" id="top">
	<div class="wrap">
		<?php if ( vp( 'status' ) ) : ?><div class="status"><?php echo esc_html( vp( 'status' ) ); ?></div><?php endif; ?>
		<h1><?php echo esc_html( vp( 'headline' ) ); ?></h1>
		<p><?php echo esc_html( vp( 'intro' ) ); ?></p>
		<div class="btns">
			<a class="btn btn-primary" href="#work">See my work</a>
			<a class="btn btn-ghost" href="#contact">Get in touch</a>
		</div>
	</div>
</section>

<section id="work">
	<div class="wrap">
		<div class="sec-head">
			<h2>Selected work</h2>
			<p>Sites and products I've built and shipped.</p>
		</div>
		<div class="work-list">
		<?php if ( $projects->have_posts() ) : while ( $projects->have_posts() ) : $projects->the_post();
			$url  = get_post_meta( get_the_ID(), '_vp_url', true );
			$tags = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( get_the_ID(), '_vp_tags', true ) ) ) ); ?>
			<article class="project">
				<?php if ( has_post_thumbnail() ) : ?>
					<span class="shot"><?php the_post_thumbnail( 'vp-shot', array( 'loading' => 'lazy' ) ); ?></span>
				<?php else : ?>
					<span class="shot empty" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span>
				<?php endif; ?>
				<div>
					<h3><?php the_title(); ?></h3>
					<?php if ( $tags ) : ?><ul class="tags"><?php foreach ( $tags as $t ) echo '<li>' . esc_html( $t ) . '</li>'; ?></ul><?php endif; ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php if ( $url ) : ?><a class="visit" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">Visit site</a><?php endif; ?>
				</div>
			</article>
		<?php endwhile; wp_reset_postdata(); else :
			$demo = array(
				array( 'Studio website', 'Custom theme with block patterns so the team can edit every page without a developer.', 'Custom theme, Gutenberg' ),
				array( 'Online store', 'WooCommerce store with a rebuilt checkout and a 40% faster mobile load time.', 'WooCommerce, Performance' ),
				array( 'Member portal', 'A plugin that adds gated content, accounts and a payments dashboard.', 'Plugin, REST API' ),
			);
			foreach ( $demo as $p ) : ?>
			<article class="project">
				<span class="shot empty" aria-hidden="true"><?php echo esc_html( $p[0][0] ); ?></span>
				<div>
					<h3><?php echo esc_html( $p[0] ); ?></h3>
					<ul class="tags"><?php foreach ( explode( ',', $p[2] ) as $t ) echo '<li>' . esc_html( trim( $t ) ) . '</li>'; ?></ul>
					<p><?php echo esc_html( $p[1] ); ?></p>
				</div>
			</article>
		<?php endforeach; endif; ?>
		</div>
	</div>
</section>

<section class="about" id="about">
	<div class="wrap">
		<div class="sec-head">
			<h2>About</h2>
			<p>How I work and what I can build for you.</p>
		</div>
		<div class="about-grid">
			<div class="about-text">
				<?php foreach ( $about as $para ) echo '<p>' . esc_html( $para ) . '</p>'; ?>
			</div>
			<ul class="skills">
				<?php foreach ( $skills as $s ) echo '<li>' . esc_html( $s ) . '</li>'; ?>
			</ul>
		</div>
	</div>
</section>

<section class="contact" id="contact">
	<div class="wrap">
		<h2>Have a project in mind?</h2>
		<?php if ( $email ) : ?><a class="mail" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>
		<ul class="social">
			<?php if ( vp( 'github' ) ) : ?><li><a href="<?php echo esc_url( vp( 'github' ) ); ?>" target="_blank" rel="noopener">GitHub</a></li><?php endif; ?>
			<?php if ( vp( 'linkedin' ) ) : ?><li><a href="<?php echo esc_url( vp( 'linkedin' ) ); ?>" target="_blank" rel="noopener">LinkedIn</a></li><?php endif; ?>
		</ul>
	</div>
</section>

</main>
<?php get_footer();
