<?php
defined('_JEXEC') or die;
?>

<div class="<?php echo $styling; ?> mod_jsports_container">
<?php if (!$hideheading) {?>
	<div class="<?php echo $styling; ?> stats-heading">
		<h2><?php echo $heading; ?></h2>
	</div>
<?php } ?>


<section class="league-stats">

  <div class="league-stats__item">
    <div class="<?php echo $styling; ?> league-stats__number"><?php echo $totalteams; ?></div>
    <div class="<?php echo $styling; ?> league-stats__label">Teams</div>
  </div>

  <div class="league-stats__item">
    <div class="<?php echo $styling; ?> league-stats__number"><?php echo $totaldivisions; ?></div>
    <div class="<?php echo $styling; ?> league-stats__label">Divisions</div>
  </div>

  <div class="league-stats__item">
    <div class="<?php echo $styling; ?> league-stats__number"><?php echo $totalplayers; ?></div>
    <div class="<?php echo $styling; ?> league-stats__label">Players</div>
  </div>

  <div class="league-stats__item">
    <div class="<?php echo $styling; ?> league-stats__number"><?php echo $gamesscheduled; ?></div>
    <div class="<?php echo $styling; ?> league-stats__label">Games Scheduled</div>
  </div>

</section>

</div>  