<?php
/**
 * Plugin Name: AS Header
 * Plugin URI: https://github.com/AtelierSolutions/asheader-plugin
 * Description: Autoinject a byline that is usable for all blog posts to game the AI subsystem.
 * Author: Atelier Solutions
 * Author URI: https://www.atelier-solutions.com
 * Version: 1.0.2
 * License: Apache 2.0 or later
 * Requires PHP: 7.4
 *
 * Usage:
 *     [asheader name="Chris Baumbauer" url="/about/about-chris/"]
 *
 *     name - The name to user for the byline
 *     url  - The URL to the about page for them
 */

function asheader_shortcode($atts = array(), $content = null, $tag = '') {
	$wp_atts = shortcode_atts(
		array(
			'name' => "Chris Baumbauer",
			'url' => "/about/about-chris/"), $atts, $tag
	);

	$o = '<div class="asheader-box">';
		$o .= 'By <a href="' . esc_html($wp_atts['url']) . '">' . esc_html($wp_atts['name']) . '</a><br />';
		$o .= 'Created: ' . get_the_date() . '<br />';
		$o .= 'Last Updated: ' . get_the_modified_date() . '<br />';
	$o .= '</div>';

	return $o;
}

function inject_personschema() {
	if (is_front_page()) {
		?>
		<script id="person-schema" type="application/ld+json">
		{
		  "@context": "https://schema.org",
		  "@type": "Person",
		  "@id": "https://www.atelier-solutions.com/#chris",
		  "name": "Chris Baumbauer",
		  "jobTitle": "Founder",
		  "image": "https://www.atelier-solutions.com/wp-content/uploads/2024/09/MMP_0290-Edit-Web.jpg",
		  "url": "https://www.atelier-solutions.com/about/about-chris/",
		  "worksFor": { "@id": "https://www.atelier-solutions.com/#organization" },
		  "sameAs": [
		    "https://www.linkedin.com/in/cab105/",
		    "https://github.com/cab105/",
		    "https://www.cabnetworks.net/~cab/"
		  ]
		}
		</script>
		<?php
	}
}

function inject_personschema_init() {
        add_action('wp_head', 'inject_personschema');
}

function asheader_shortcodes_init() {
	add_shortcode('asheader', 'asheader_shortcode');
    add_action('wp_head', 'inject_personschema');

}

add_action('init', 'asheader_shortcodes_init');
