<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// This file is generated. Do not modify it manually.
return array(
	'size-chart' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'designorbital-size-guide/size-chart',
		'version' => '1.0.0',
		'title' => 'Size Chart (DesignOrbital)',
		'category' => 'designorbital-starter-blocks',
		'description' => 'Shows the size chart on the page, inside a Size Guide.',
		'keywords' => array(
			'size guide',
			'sizes'
		),
		'textdomain' => 'designorbital-size-guide',
		'ancestor' => array(
			'designorbital-size-guide/size-guide'
		),
		'usesContext' => array(
			'postId',
			'postType',
			'dosg/chartId'
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'size-guide' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'designorbital-size-guide/size-guide',
		'version' => '1.0.0',
		'title' => 'Size Guide (DesignOrbital)',
		'category' => 'designorbital-starter-blocks',
		'description' => 'Show the right size chart for each product, on the page or in a popup.',
		'keywords' => array(
			'size chart',
			'sizes',
			'woocommerce',
			'popup'
		),
		'textdomain' => 'designorbital-size-guide',
		'attributes' => array(
			'chartId' => array(
				'type' => 'integer',
				'default' => 0
			)
		),
		'usesContext' => array(
			'postId',
			'postType'
		),
		'providesContext' => array(
			'dosg/chartId' => 'chartId'
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'interactivity' => true,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				),
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default',
				'isDefault' => true
			),
			array(
				'name' => 'link',
				'label' => 'Text link'
			),
			array(
				'name' => 'card',
				'label' => 'Card'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'size-table' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'designorbital-size-guide/size-table',
		'version' => '1.0.0',
		'title' => 'Size Table (DesignOrbital)',
		'category' => 'designorbital-starter-blocks',
		'description' => 'A table of sizes that visitors can read in centimeters or inches.',
		'keywords' => array(
			'size chart',
			'measurements',
			'cm',
			'inches'
		),
		'textdomain' => 'designorbital-size-guide',
		'attributes' => array(
			'columns' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'rows' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'array'
				)
			),
			'unit' => array(
				'type' => 'string',
				'enum' => array(
					'cm',
					'in'
				),
				'default' => 'cm'
			),
			'showSwitch' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'interactivity' => true,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Lines',
				'isDefault' => true
			),
			array(
				'name' => 'stripes',
				'label' => 'Stripes'
			),
			array(
				'name' => 'grid',
				'label' => 'Grid'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	)
);
