<?php
/**
 * Danish admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Hurtig start</h2>
<ol>
	<li>Gå til <strong>maca DownList → Lister</strong> og opret en eller flere lister.</li>
	<li>Gå til <strong>maca DownList → Tilføj ny</strong> og opret en fil: titel, beskrivelse, miniature og downloadfil.</li>
	<li>Tilknyt hver fil til mindst én liste på redigeringsskærmen.</li>
	<li>Publicer filen og tilføj shortcode eller blok på en side.</li>
</ol>

<h2>Listerubrikker</h2>
<p>Under <strong>maca DownList → Lister</strong> kan du angive <strong>Visningsrubrik</strong> og <strong>Introtekst</strong> ved oprettelse eller redigering af en liste. Tom rubrik = listens navn.</p>

<h2>Shortcode</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Uden <code>list</code> (eller med <code>list="all"</code>): alle lister vises grupperet.</p>
<pre><code>[maca_downlist list="din-liste-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — Liste-slug eller term-ID. Udelad for alle lister.</li>
	<li><strong>layout</strong> — <code>grid</code> eller <code>list</code>.</li>
	<li><strong>limit</strong> — Maks. antal filer (<code>-1</code> = alle).</li>
	<li><strong>heading</strong> — <code>yes</code> eller <code>no</code>.</li>
</ul>

<h2>Blokeditor</h2>
<p>Søg efter <strong>maca DownList List</strong>, vælg liste og layout.</p>

<h2>Upload af filer</h2>
<p>Brug <strong>Vælg miniature</strong> og <strong>Vælg fil</strong> / <strong>Erstat fil</strong> via WordPress mediebibliotek. Valgfri <strong>Mere information URL</strong> og <strong>Sorteringsrækkefølge</strong>.</p>

<h2>PDF-filer</h2>
<p>PDF viser <strong>Vis</strong> og <strong>Download</strong>. Andre filtyper har én downloadknap.</p>

<h2>Filtype på webstedet</h2>
<p>Filtype vises med ikon under beskrivelsen.</p>

<h2>Indstillinger</h2>
<p>Under <strong>maca DownList → Indstillinger</strong>: standardlayout og valgfri <strong>Powered by maca DownList</strong>-tekst.</p>

<h2>Sprog</h2>
<p>maca DownList findes på otte sprog. WordPress indlæser den rigtige <code>.mo</code>-fil ud fra webstedets sprog.</p>
<p>Denne guide vises på dit <strong>brugersprog</strong> i wp-admin.</p>
