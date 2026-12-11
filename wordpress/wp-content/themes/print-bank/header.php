<!DOCTYPE html>
<html <?php language_attributes(); ?>> <!-- this sets the websites attributes -->
<head>
    <meta charset="<?php bloginfo('charset'); ?>"> <!-- charector encoding -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?> <!-- wordpress to have plugins etc -->
</head>
<body <?php body_class(); ?>> <!-- worpress css clases to the body -->
<?php wp_body_open(); ?> <!-- for wordpress to add content after the tag -->