<?php
defined('_JEXEC') or die;
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<div class="<?php echo $styling; ?> mod_jsports_container">
<?php if (!$hideheading) {?>
	<div class="<?php echo $styling; ?> stats-heading">
		<h2><?php echo $heading; ?></h2>
	</div>
<?php } ?>


<section class="stats-strip <?php echo $styling; ?>-stats-strip">


  <div class="<?php echo $styling; ?> stat-card <?php echo $styling; ?>-card">
    <i class="fa-solid fa-shirt"></i>
    <div class="number"><?php echo $totalteams; ?></div>
    <div class="label">Teams</div>
  </div>

  <div class="<?php echo $styling; ?> stat-card <?php echo $styling; ?>-alt-card">
    <i class="fa-solid fa-shield-halved"></i>
    <div class="number"><?php echo $totaldivisions?></div>
    <div class="label">Divisions</div>
  </div>

  <div class="<?php echo $styling; ?> stat-card <?php echo $styling; ?>-alt-card">
    <i class="fa-solid fa-user"></i>
    <div class="number"><?php echo $totalplayers; ?></div>
    <div class="label">Players</div>
  </div>

  <div class="<?php echo $styling; ?> stat-card <?php echo $styling; ?>-alt-card">
    <i class="fa-solid fa-calendar-days"></i>
    <div class="number"><?php echo $gamesscheduled; ?></div>
    <div class="label">Games Scheduled</div>
  </div>
  
</section>

</div>