<?php
if (!isset($titlePage)) {
    $titlePage = 'Ondes Temporelles';
}
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title><?= htmlspecialchars($titlePage) ?></title>

<link rel="stylesheet" href="css/style.css?v=<?= time() ?>">

<script type="module" src="js/script.js"></script>