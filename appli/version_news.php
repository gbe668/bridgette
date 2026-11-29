<?php
require("configuration.php");
require("bridgette_bdd.php");
?>

<!DOCTYPE HTML>
<html>
<head>	
	<title>Bridg'ette</title>	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">	
	<meta name="viewport" content="width=device-width, initial-scale=1">	
	<link rel="stylesheet" href="css/bridgestylesheet.css" />
	<link rel="icon" type="image/x-icon" href="images/favicon.ico">
<?php securityCsrfHead(); ?>
</head>
<style>
.xlig {
	vertical-align:middle;
	text-align:left;
	border:.5pt solid windowtext;
	padding-left: 5px;
	padding-right: 5px;
	border-top:none;
	border-left:none;
	background:#ffffff;
	}

</style>
<script>
function gotoindex() {
	var nextstring = "bridgette.php";
	bridgetteNavigate( nextstring );
};
</script>

<body>	
	<h1 style="text-align: center" id="top">Suivi des versions de l'application</h1>
	
	<?php require __DIR__ . '/version_news_table.inc.php'; ?>
	<p style="text-align: center"><button class="mySmallButton" onclick="gotoindex()">Retour page d'accueil</button></p>
	<div class="return"><img src="images/icon_return.png" style="width:40px;" onclick="gotoindex()"/></div>
</body>
</html>
