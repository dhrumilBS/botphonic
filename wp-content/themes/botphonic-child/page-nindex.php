<?php get_header(); ?>


<?php
$args = array(
	'post_type'      => 'page',
	'posts_per_page' => -1,
);

$query = new WP_Query($args);
$total = $query->found_posts;
?>

<div class="py-5">
	<div class="container">
		<div class="page-header">
			<h1>All Pages</h1>
			<p><?php echo esc_html($total); ?> pages available</p>
		</div>
	</div>

	<div class="search-box">
		<div class="container">
			<input type="text" id="searchInput" placeholder="Search pages...">
		</div>
	</div>

	<div class="container">

		<?php if ($query->have_posts()) : ?>
			<div class="pages-grid">
				<?php while ($query->have_posts()) : $query->the_post();
					$post_id = get_the_ID();
					$noindex = (get_post_meta($post_id, '_yoast_wpseo_meta-robots-noindex', true) === '1');
					$index_status = $noindex ? 'Noindex' : 'Index';
					$slug = get_post_field('post_name', $post_id);
					$date = get_the_date('d M Y');
					$title = get_the_title();
				?>

					<div class="page-card glass-card" data-title="<?php echo esc_attr(strtolower($title)); ?>">
						<div class="glass-card-img">
							<?php if (has_post_thumbnail()) : ?>
								<?php the_post_thumbnail('medium', ['loading' => 'lazy']); ?>
							<?php else : ?>
								<img src="https://botphonic.ai/wp-content/uploads/2025/12/Botphonic-feature-placeholder.webp" loading="lazy" alt="Botphonic Page Thumbnail">
							<?php endif; ?>
						</div>
						<div class="glass-body">
							<span class="badge <?php echo $noindex ? 'badge-noindex' : 'badge-index'; ?>">
								<?php echo esc_html($index_status); ?>
							</span>
							<h4><a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html($title); ?></a></h4>
							<div class="meta-info">
								<code><?php echo esc_html($slug); ?></code>
								<span><?php echo esc_html($date); ?></span>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<p class="no-results">No pages found.</p>
		<?php endif; ?>
	</div>
</div>

<script>
	const searchInput = document.getElementById('searchInput');
	const cards = document.querySelectorAll('.page-card');
	searchInput.addEventListener('keyup', function() {
		const value = this.value.toLowerCase();
		cards.forEach(card => {
			const title = card.dataset.title || '';
			card.style.display = title.includes(value) ? "flex" : "none";
		});
	});
</script>

<?php wp_reset_postdata(); ?>
<?php get_footer(); ?>