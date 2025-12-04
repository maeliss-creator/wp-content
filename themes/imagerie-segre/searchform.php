<form method="get" id="form" action="<?php echo esc_url(home_url()); ?>/">
	<input type="text" value="<?php the_search_query(); ?>" name="s" id="s">
	<input type="submit" id="submit">
</form>