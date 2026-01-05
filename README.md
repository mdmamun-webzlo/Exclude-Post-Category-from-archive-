# Exclude-Post-Category-from-archive-
If you don't want to show any category post on archive page then you can put this code on theme function.php file with the category id.

$query->set( 'category__not_in', array(151) );

Exclude category ID  = 151 (Category Name = Destinations)
