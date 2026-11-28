<?php

/**
 * Example page for the Toptipper addon.
 * "kal" loads the configuration config/tipp/kal.tipp.
 */
$multi = 'kal';
require __DIR__ . '/init.php';
?>
<div class="toptipper-box">
<?php include PATH_TO_ADDONDIR . '/tipp/toptipper.php'; ?>
</div>
