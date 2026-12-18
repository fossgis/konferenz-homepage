<?php
// $shopOffen blendet Ticketshop und Knöpfe ein, automatisch ab dem Verkaufsstart (deutsche Zeit).
// $vorOrtAusgebucht zeigt den Hinweis auf Onlinetickets und Warteliste.
$verkaufsstart = new DateTimeImmutable('2027-01-07 00:00', new DateTimeZone('Europe/Berlin'));
$shopOffen = new DateTimeImmutable('now') >= $verkaufsstart;
$vorOrtAusgebucht = false;
?>
<!doctype html>
<html lang="de">

<head>
	<?php include "../inc/meta.inc"; ?>

	<base href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>">
	<title>FOSSGIS 2027 - Tickets und Anmeldung</title>

	<link rel="stylesheet" href="./css/normalize.css">
	<link rel="stylesheet" href="./css/base.css">
	<link rel="stylesheet" href="./css/anmeldung.css">
	<link rel="stylesheet" href="./css/print.css" media="print">
<?php if ($shopOffen): ?>
	<link rel="stylesheet" type="text/css" href="https://pretix.eu/fossgis/2027/widget/v2.css" crossorigin>
	<script type="text/javascript" src="https://pretix.eu/widget/v2.de.js" async crossorigin></script>
<?php endif; ?>
</head>

<body id="anmeldung">

	<?php include "../inc/header.inc"; ?>

	<section class="kopf" aria-labelledby="seitentitel">
		<h2 id="seitentitel">Tickets für die FOSSGIS-Konferenz 2027</h2>
		<dl>
			<div>
				<dt>Wann</dt>
				<dd>9.–13. März 2027</dd>
				<dd>Di Workshops, Mi–Fr Konferenz,<br>Sa OSM-Samstag</dd>
			</div>
			<div>
				<dt>Wo</dt>
				<dd>Heidelberg oder online</dd>
				<dd>Universität, audiMAX und Mathematikon (<a href="./standort/">Anfahrt</a>)</dd>
			</div>
			<div>
				<dt>Preise</dt>
<?php if ($vorOrtAusgebucht): ?>
				<dd>vor Ort ausgebucht, 100 € online</dd>
<?php else: ?>
				<dd>385 € vor Ort, 100 € online</dd>
<?php endif; ?>
				<dd>ermäßigt 140 € bzw. 30 €,<br><a href="./anmeldung/#Kostenfrei">kostenfrei für Beitragende</a></dd>
			</div>
		</dl>
<?php if ($shopOffen): ?>
		<a class="cta" href="./anmeldung/#Anmeldeformular">Zum Ticketshop</a>
<?php else: ?>
		<p>Der Ticketverkauf startet am Donnerstag, 07.01.2027.</p>
<?php endif; ?>
		<ol class="wegweiser" aria-label="In drei Schritten zum Ticket">
			<li><a href="./anmeldung/#Tickets">Ticket aussuchen</a><br>vor Ort oder online</li>
			<li><a href="./anmeldung/#Extras">Extras wählen</a><br>Workshops, Mittagessen, Exkursionen</li>
			<li><a href="./anmeldung/#Anmeldeformular">Bestellen und bezahlen</a><br>im Ticketshop auf dieser Seite</li>
		</ol>
	</section>

	<h3 class="schritt" id="Tickets">Ticket aussuchen</h3>

	<table class="tickets">
		<caption>Preise und Leistungen <small>(alle Preise inkl. MwSt.)</small></caption>
		<thead>
			<tr>
				<td></td>
				<th>Vor Ort in Heidelberg</th>
				<th>Online</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<th>Regulär</th>
				<td>385 €</td>
				<td>100 €</td>
			</tr>
			<tr>
				<th>
					Ermäßigt
					<small>Schüler:innen, Azubis, Freiwilligendienstleistende, Studierende, Rentner:innen, Arbeitslose (mit Nachweis)</small>
				</th>
				<td>140 €</td>
				<td>30 €</td>
			</tr>
			<tr>
				<th>
					Beitragende
					<small><a href="./anmeldung/#Kostenfrei">Bedingungen siehe unten</a></small>
				</th>
				<td>0 € - 385 €</td>
				<td>
					0 €
					<small>nur Community-Ticket</small>
				</td>
			</tr>
			<tr>
				<th>
					Samstagticket
					<small>nur für den OSM-Samstag und Community Sprint am 13.03.</small>
				</th>
				<td>0 €</td>
				<td>–</td>
			</tr>
		</tbody>
		<tbody>
			<tr><th colspan="3">Enthalten</th></tr>
			<tr>
				<th>Vorträge Mi–Fr</th>
				<td>im audiMAX und als Stream</td>
				<td>als Livestream</td>
			</tr>
			<tr>
				<th>Chat und Fragenfunktion</th>
				<td>enthalten</td>
				<td>enthalten</td>
			</tr>
			<tr>
				<th>Anwendertreffen</th>
				<td>vor Ort und online</td>
				<td>online</td>
			</tr>
			<tr>
				<th>Pausensnacks, Konferenztasche</th>
				<td>enthalten</td>
				<td>nicht enthalten</td>
			</tr>
			<tr>
				<th>Abendveranstaltung, Tagungsband, T-Shirt</th>
				<td>ohne Aufpreis, bitte <a href="./anmeldung/#Extras">mitbestellen</a></td>
				<td>nicht enthalten</td>
			</tr>
		</tbody>
	</table>

	<p class="hinweis">Für die Konferenz von Mittwoch bis Freitag gibt es keine Tagestickets. Tickets sind personengebunden und nicht übertragbar. Bei ermäßigten Tickets zeigen Sie den Nachweis beim Check-in vor Ort vor.</p>

	<h4 id="Kostenfrei">Kostenfreies Ticket für Beitragende</h4>
	<p>Wer zur Konferenz beiträgt, kann kostenfrei vor Ort teilnehmen. Ein kostenfreies Onlineticket gibt es nur als Community-Ticket.</p>
	<ul>
		<li><b>Vortrag oder Workshop</b> (keine Lightning Talks, keine Poster): Sie bekommen automatisch einen Gutscheincode per E-Mail, einen pro Einreichung.</li>
		<li><b>Mindestens 10 Stunden Helfen:</b> ab Anfang Januar im Helfer:innensystem registrieren (siehe <a href="./helfen/">Helfen</a>) und den Gutscheincode per <a href="mailto:helfen@fossgis.de?subject=Anfrage_Gutscheincode_Helferticket">E-Mail an das Helfer:innenteam</a> anfordern.</li>
		<li><b>Anderer Beitrag zur Community</b>, zum Beispiel aktives Mapping bei OpenStreetMap (<a href="https://blog.openstreetmap.org/2020/08/20/active-osm-contributor-membership-program/">mindestens 42 Mappingtage in den letzten 365 Tagen</a>) oder Entwicklung freier GIS-Software: im Ticketshop das Community-Ticket bestellen und Ihren Beitrag in der Begründung beschreiben. Das Orgateam prüft die Bestellung und gibt das Ticket erst danach frei. Sie erhalten eine Zusage oder Absage.</li>
	</ul>
	<p>Beim Einlösen eines Gutscheincodes zeigt der Ticketshop zunächst den normalen Preis an. Sie entscheiden selbst, wie viel Sie zahlen, von 0 bis 385 €.</p>

	<h3 class="schritt" id="Extras">Extras wählen</h3>
	<p>Nachdem Sie im Ticketshop Ihr Ticket ausgewählt haben, können Sie im nächsten Schritt Folgendes hinzubuchen:</p>

	<table class="extras" aria-label="Zusätzlich buchbare Extras">
		<tbody>
			<tr>
				<th id="Workshop">
					Workshop, 180 Minuten
					<small>Dienstag, 09.03., nur mit Konferenzticket vor Ort, keine Ermäßigung, begrenzte Plätze</small>
				</th>
				<td>180 €</td>
			</tr>
			<tr>
				<th>
					Workshop, 90 Minuten
					<small>Mittwoch bis Freitag, nur mit Konferenzticket vor Ort, keine Ermäßigung, begrenzte Plätze</small>
				</th>
				<td>130 €</td>
			</tr>
			<tr>
				<th>
					Mittagessen in der Mensa
					<small>tageweise, Vollzeitstudierende 5 € pro Essen</small>
				</th>
				<td>8,50 € pro Essen</td>
			</tr>
			<tr>
				<th>
					<a href="./socialevents/exkursionen.php">Exkursionen</a>
					<small>begrenzte Plätze</small>
				</th>
				<td>je nach Angebot</td>
			</tr>
			<tr>
				<th>
					<a href="./socialevents/#Abendveranstaltung">Abendveranstaltung</a>, Tagungsband, T-Shirt
					<small>nur mit Konferenzticket vor Ort, solange der Vorrat reicht, über eine <a href="https://fossgis.de/verein/spenden/">Spende</a> freuen wir uns</small>
				</th>
				<td>0 €</td>
			</tr>
		</tbody>
	</table>

	<p>Die Workshops sind interaktiv und finden in einem Raum mit Laptops im <a href="./standort/">Mathematikon</a> statt, meist mit <a href="https://live.osgeo.org/de/index.html">OSGeoLive</a>. Welche es gibt, steht im <a href="./programm/">Programm</a>.</p>
	<p>Die Konferenz geht bis Freitag. Am Samstag, 13.03., folgen im Mathematikon der <b>OSM-Samstag und der Community Sprint</b>. Beide sind kostenfrei, bitte buchen Sie dafür im Ticketshop das Samstagticket.</p>

<?php if ($shopOffen): ?>
	<div class="sticky-cta">
		<span><?php echo $vorOrtAusgebucht ? "vor Ort ausgebucht" : "vor Ort 385 €"; ?>, online 100 €</span>
		<a class="cta" href="./anmeldung/#Anmeldeformular">Zum Ticketshop</a>
	</div>
<?php endif; ?>

	<h3 class="schritt" id="Anmeldeformular">Bestellen und bezahlen</h3>

	<ul class="vertrauen">
		<li>Zahlung per Überweisung oder PayPal</li>
		<li>kostenfrei stornierbar bis 14 Tage vor der Konferenz</li>
		<li>Rechnung zum Download</li>
	</ul>

<?php if ($vorOrtAusgebucht): ?>
	<p class="highlight">Die Konferenz vor Ort ist ausgebucht. Onlinetickets sind weiterhin erhältlich. Wenn die Warteliste aktiv ist, können Sie sich im Ticketshop für ein Vor-Ort-Ticket eintragen.</p>
<?php endif; ?>
<?php if ($shopOffen): ?>
	<p>Haben Sie einen Gutscheincode? Den lösen Sie unten im Ticketshop ein. Falls der Ticketshop nicht angezeigt wird, öffnen Sie ihn <a href="https://pretix.eu/fossgis/2027/">direkt bei pretix</a>.</p>
	<div id="shop">
		<pretix-widget event="https://pretix.eu/fossgis/2027/"></pretix-widget>
		<noscript>
			<div class="pretix-widget">
				<div class="pretix-widget-info-message">
					JavaScript ist in Ihrem Browser deaktiviert. Öffnen Sie den <a target="_blank" rel="noopener" href="https://pretix.eu/fossgis/2027/">Ticketshop direkt bei pretix</a>.
				</div>
			</div>
		</noscript>
	</div>
<?php else: ?>
	<p class="highlight">Der Ticketshop wird am Donnerstag, 07.01.2027, hier freigeschaltet.</p>
<?php endif; ?>

	<h3 class="schritt fertig" id="Danach">Nach der Bestellung</h3>
	<ul>
		<li>Per E-Mail erhalten Sie einen Link zu Ihrer Bestellung. Dort finden Sie sofort die Rechnung und nach Zahlungseingang das Ticket. Über den Link können Sie die Bestellung auch ändern oder bis 14 Tage vor der Konferenz kostenfrei stornieren.</li>
		<li>Am 04.03.2027 schicken wir Ihnen alle Infos zur Teilnahme.</li>
		<li>Workshops nachbuchen: siehe <a href="./faq.php">FAQ</a>.</li>
	</ul>

	<h3>Noch Fragen?</h3>
	<p id="Bildungszeit">Sie möchten Bildungszeit (Bildungsurlaub) für die Konferenz nehmen? Alles dazu steht auf der Seite <a href="./anmeldung/bildungszeit.php">Bildungszeit</a>.</p>
	<p>Antworten zu Rechnung, Umbuchung, Barrierefreiheit und mehr finden Sie in der <a href="./faq.php">FAQ</a>. Außerdem erreichen Sie uns per E-Mail an <a href="mailto:konferenz-orga@fossgis.de?subject=Konferenzorganisationsteam_erreichen">konferenz-orga@fossgis.de</a> oder im Matrix-Raum <a href="https://matrix.to/#/!XajsOFLRhsznebfosT:matrix.org">#FOSSGIS2027:matrix.org</a>. Fragen zum Programm beantwortet das <a href="mailto:programm@fossgis.de?subject=Programmkomitee_erreichen">Programmkomitee</a>.</p>

	<?php include('../inc/footer.inc'); ?>

</body>

</html>
