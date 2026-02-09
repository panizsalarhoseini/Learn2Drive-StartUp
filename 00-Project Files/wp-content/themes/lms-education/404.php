<?php get_header(); ?>

<div id="content">
	<div class="container">
		<div class="not-found py-5 text-center">
			<h1><?php echo esc_html(get_theme_mod('lms_education_404_page_title',__('404 Not Found','lms-education')));?></h1>
			<p class="text-404"><?php echo esc_html(get_theme_mod('lms_education_404_page_content',__('Sorry, no posts matched your criteria.','lms-education')));?></p>
			<?php get_search_form(); ?>
		</div>
	</div>
</div>

<?php get_footer(); ?>