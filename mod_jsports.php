<?php
defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Factory;
use FP4P\Component\JSports\Site\Services\SecurityService;
use FP4P\Component\JSports\Site\Services\ProgramsService;
use FP4P\Component\JSports\Site\Objects\stats\TotalTeams;
use FP4P\Component\JSports\Site\Objects\stats\GameStatistics;
use FP4P\Component\JSports\Site\Objects\stats\TotalDivisions;
use FP4P\Component\JSports\Site\Objects\stats\RosterStatistics;

// Register the CSS file
$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->registerAndUseStyle(
    'mod_jsports',
    'modules/mod_jsports/media/css/style.css'
    );

// require_once __DIR__ . '/helper.php';

// Get data from helper
// $greeting = ModHelloWorldHelper::getGreeting($params);

$programid = $params->get('programid', 0);
$program = ProgramsService::getItem($programid);
$layout = $params->get('layout','default');

$wa->registerAndUseStyle(
    'mod_jsports',
    'modules/mod_jsports/media/css/' . $layout . '.css'
    );

$hideheading = $params->get('hideheading',0);
$customheader = $params->get('customheading', false);
$heading = $params->get('heading','');
$styling = $params->get('styling','');

//getGameStatistics
if ($customheader) {
    $heading = $heading;    
} else {
    $heading = $program->name;
}

// Replace %P% tag with program name in the heading
if (str_contains($heading,'%p%')) {
    $heading = str_ireplace('%p%',$program->name,$heading);
}
 
// Establish context and retrieve data
$context = array();
$context['programid'] = $programid;

$tobj = new TotalTeams($context);
$totalteams = $tobj->getData();

$dobj = new TotalDivisions($context);
$totaldivisions = $dobj->getData();

$gobj = new GameStatistics($context);
$gamestats = $gobj->getData();

$totalgames = $gamestats['totalgames'];
$gamesscheduled = $gamestats['gamesscheduled'];
$gamescompleted = $gamestats['gamescompleted'];

$robj = new RosterStatistics($context);
$rosterstats = $robj->getData();
$totalplayers = $rosterstats['totalplayers'];
$totalstaff = $rosterstats['totalstaff'];

// Load the module layout
require ModuleHelper::getLayoutPath('mod_jsports', $layout);
