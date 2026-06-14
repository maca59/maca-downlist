<?php
/**
 * German admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Schnellstart</h2>
<ol>
	<li>Gehen Sie zu <strong>maca DownList → Listen</strong> und erstellen Sie eine oder mehrere Listen.</li>
	<li>Gehen Sie zu <strong>maca DownList → Neu hinzufügen</strong> und erstellen Sie eine Datei: Titel, Beschreibung, Vorschaubild und Download-Datei.</li>
	<li>Ordnen Sie jede Datei mindestens einer Liste zu.</li>
	<li>Veröffentlichen Sie die Datei und fügen Sie Shortcode oder Block auf einer Seite ein.</li>
</ol>

<h2>Listenüberschriften</h2>
<p>Unter <strong>maca DownList → Listen</strong> können Sie <strong>Anzeigeüberschrift</strong> und <strong>Intro-Text</strong> setzen. Leere Überschrift = Listenname.</p>

<h2>Shortcode</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Ohne <code>list</code> (oder mit <code>list="all"</code>): alle Listen gruppiert anzeigen.</p>
<pre><code>[maca_downlist list="ihre-listen-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — Listen-Slug oder Term-ID.</li>
	<li><strong>layout</strong> — <code>grid</code> oder <code>list</code>.</li>
	<li><strong>limit</strong> — Max. Dateien (<code>-1</code> = alle).</li>
	<li><strong>heading</strong> — <code>yes</code> oder <code>no</code>.</li>
</ul>

<h2>Block-Editor</h2>
<p>Suchen Sie <strong>maca DownList List</strong>, wählen Sie Liste und Layout.</p>

<h2>Dateien hochladen</h2>
<p><strong>Vorschaubild wählen</strong> und <strong>Datei wählen</strong> / <strong>Datei ersetzen</strong> über die WordPress-Mediathek. Optional <strong>Weitere Informationen URL</strong> und <strong>Sortierreihenfolge</strong>.</p>

<h2>PDF-Dateien</h2>
<p>Bei PDF: <strong>Ansehen</strong> und <strong>Herunterladen</strong>. Andere Dateitypen: ein Download-Button.</p>

<h2>Dateityp auf der Website</h2>
<p>Dateityp mit Icon unter der Beschreibung.</p>

<h2>Einstellungen</h2>
<p>Unter <strong>maca DownList → Einstellungen</strong>: Standardlayout und optional <strong>Powered by maca DownList</strong>.</p>

<h2>Sprachen</h2>
<p>maca DownList ist in acht Sprachen verfügbar. WordPress lädt die passende <code>.mo</code>-Datei.</p>
<p>Diese Anleitung wird in Ihrer <strong>Benutzersprache</strong> in wp-admin angezeigt.</p>
