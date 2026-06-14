<?php
/**
 * Norwegian admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Hurtigstart</h2>
<ol>
	<li>Gå til <strong>maca DownList → Lister</strong> og opprett en eller flere lister.</li>
	<li>Gå til <strong>maca DownList → Legg til ny</strong> og opprett en fil: tittel, beskrivelse, miniatyr og nedlastingsfil.</li>
	<li>Knytt hver fil til minst én liste på redigeringsskjermen.</li>
	<li>Publiser filen og legg inn kortkode eller blokk på en side.</li>
</ol>

<h2>Listerubrikker</h2>
<p>Under <strong>maca DownList → Lister</strong> kan du angi <strong>Visningsrubrikk</strong> og <strong>Introtekst</strong>. Tom rubrikk = listens navn.</p>

<h2>Kortkode</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Uten <code>list</code> (eller med <code>list="all"</code>): alle lister vises gruppert.</p>
<pre><code>[maca_downlist list="din-liste-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — Liste-slug eller term-ID.</li>
	<li><strong>layout</strong> — <code>grid</code> eller <code>list</code>.</li>
	<li><strong>limit</strong> — Maks antall filer (<code>-1</code> = alle).</li>
	<li><strong>heading</strong> — <code>yes</code> eller <code>no</code>.</li>
</ul>

<h2>Blokkredigering</h2>
<p>Søk etter <strong>maca DownList List</strong>, velg liste og layout.</p>

<h2>Last opp filer</h2>
<p>Bruk <strong>Velg miniatyr</strong> og <strong>Velg fil</strong> / <strong>Erstatt fil</strong> via WordPress mediebibliotek. Valgfri <strong>Mer informasjon URL</strong> og <strong>Sorteringsrekkefølge</strong>.</p>

<h2>PDF-filer</h2>
<p>PDF viser <strong>Vis</strong> og <strong>Last ned</strong>. Andre filtyper har én nedlastingsknapp.</p>

<h2>Filtype på nettstedet</h2>
<p>Filtype vises med ikon under beskrivelsen.</p>

<h2>Innstillinger</h2>
<p>Under <strong>maca DownList → Innstillinger</strong>: standardlayout og valgfri <strong>Powered by maca DownList</strong>-tekst.</p>

<h2>Språk</h2>
<p>maca DownList finnes på åtte språk. WordPress laster riktig <code>.mo</code>-fil basert på nettstedets språk.</p>
<p>Denne guiden vises på ditt <strong>brukerspråk</strong> i wp-admin.</p>
