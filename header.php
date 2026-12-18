<?php
/*
 * header.php
 */

include 'config.php';

// Our CSS with common's version key, or unchanged while common is older than this checkout.
$utilities_css = '/common/css/utilities.css';
$common_css    = '/common/css/common.css';
$index_css     = '/common/css/index.css';
if ( isset( $common_dir ) && is_readable( $common_dir . 'asset_url.php' ) )
{
  include_once $common_dir . 'asset_url.php';
  $utilities_css = us3lims_asset_url( $utilities_css, __DIR__ );
  $common_css    = us3lims_asset_url( $common_css, __DIR__ );
  $index_css     = us3lims_asset_url( $index_css, __DIR__ );
}

echo<<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
  <meta charset="utf-8">
  <title>UltraScan Analysis Software</title>
  <meta name="description" content="Website for the UltraScan data analysis software">
  <link rel="icon" href="images/favicon.ico">
  <link rel="stylesheet" href="$utilities_css">
  <link rel="stylesheet" href="$common_css">
  <link rel="stylesheet" href="$index_css">
</head>

<body >
<!-- begin header -->
<div id="header" class='text-left'> 

   <table class='noborder'>
   <tr><td><img src='images/USLIMS3-banner.png' alt='USLims 3 banner' /></td>
   </tr>
   </table>

HTML;

   include $common_dir . 'topmenu.php';
echo<<<HTML
</div>
<!-- Begin page content -->
<div id='page'>
   <div id='sidebar' class='pb-30em'>
     <a href="index.php">Welcome!</a>
     <a href='/uslims3_newlims/request_new_instance.php'>
        Request New LIMS</a>
     <a href="contacts.php">Contacts</a>
   </div>
HTML;
?>

