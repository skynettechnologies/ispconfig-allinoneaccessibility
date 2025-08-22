<?php

//**** Module Definition ****

// Name of the module. The module name must match the name of the module directory.
// The module name may not contain spaces.
$module['name']      = 'aioa';

// Title of the module which is dispalayed in the top navigation.
$module['title']     = 'All in One Accessibility';

// The template file of the module. This is always 'module.tpl.htm' unless
// there are any special requirements such as a three column layout.
$module['template']  = 'module.tpl.htm';

// The page that is displayed when the module is loaded.
// The path must is relative to the web/ directory
$module['startpage'] = 'aioa/index.php';

// The width of the tab. Normally you should leave this empty and
// let the browser define the width automatically.
$module['tab_width'] = '';

$module['icon'] = 'icon icon-action';
// read web config
$app->uses('getconf');
$global_config = $app->getconf->get_global_config('misc');

// Get the FAQ sections
/*$sql = "SELECT * FROM help_faq_sections";
$faq_sections = $app->db->queryAllRecords($sql);

//* The page that is displayed when the module is loaded. the path must is relative to the web directory
if(isset($_GET['go2_faq_sections_list'])){
	$module['startpage'] = 'help/faq_sections_list.php';
} else {
	if($_SESSION['s']['user']['typ'] == 'admin') {
		$module['startpage'] = 'help/version.php';
	} elseif ($global_config['show_support_messages'] == 'y') {
		$module['startpage'] = 'help/support_message_list.php';
    } elseif (!empty($faq_sections) && is_array($faq_sections) && count($faq_sections) > 0) {
        $module['startpage'] = 'help/faq_list.php?hfs_id='.$faq_sections[0]['hfs_id'];
	} else {
        $module['startpage'] = 'help/index.php';
    }
}*/

//* The width of the tab. Normally you should leave this empty and let the browser define the width automatically.
$module['tab_width'] = '';


//****  Menu Definition ****

// Make sure that the items array is empty
$items = array();

// Add a menu item with the label 'Send message'
$items[] = array( 'title'   => 'Settings',
                  'target'  => 'content',
                  'link'    => 'aioa/index.php');
// Append the menu $items defined above to a menu section labeled 'Support'
$module['nav'][] = array( 'title' => 'All in One Accessibility',
                          'open'  => 1,
                          'items' => $items);?>
