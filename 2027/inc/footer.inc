<?php
// Schulungshinweis auf Seiten ohne gemeinsamen Kopf (header.inc), nicht auf den Sponsorenseiten
if (empty($schulungenGezeigt) && basename(dirname($_SERVER['SCRIPT_NAME'])) !== 'sponsor') {
	include __DIR__ . '/schulungen.inc';
}
?>
<footer>
	<ul class="main">
		<li>
			<a href="https://www.fossgis.de/impressum/">Impressum</a>
		</li>
		<li>
			<a href="./agb.php">AGB</a>
		</li>
		<li>
			<a href="./faq.php">FAQ</a>
		</li>
		<li>
			<a href="./datenschutz.php">Datenschutzerklärung</a>
		</li>
		<li>
			<a href="https://fossgis-konferenz.de/liste.html">Liste aller FOSSGIS-Konferenzen</a>
		</li>
	</ul>
</footer>
