<?php
/**
 * Swedish admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Snabbstart</h2>
<ol>
	<li>Gå till <strong>maca DownList → Listor</strong> och skapa en eller flera listor (t.ex. Broschyrer, Programvara).</li>
	<li>Gå till <strong>maca DownList → Lägg till ny</strong> och skapa en fil: rubrik, beskrivning, tumnagel och nedladdningsfil.</li>
	<li>Koppla varje fil till minst en lista på redigeringssidan.</li>
	<li>Publicera filen och lägg kortkod eller block på en sida.</li>
</ol>

<h2>Listrubriker</h2>
<p>Under <strong>maca DownList → Listor</strong> kan du när du skapar eller redigerar en lista ange <strong>Visningsrubrik</strong> och <strong>Introtext</strong> ovanför filerna på webbplatsen. Tom rubrik = listans namn.</p>

<h2>Kortkod</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Utan <code>list</code> (eller med <code>list="all"</code>): alla listor visas grupperade med rubrik och filer.</p>
<pre><code>[maca_downlist list="din-lista-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — Listans slug eller term-ID. Utelämna för alla listor.</li>
	<li><strong>layout</strong> — <code>grid</code> (standard) eller <code>list</code>.</li>
	<li><strong>limit</strong> — Max antal filer (<code>-1</code> = alla).</li>
	<li><strong>heading</strong> — <code>yes</code> (standard) eller <code>no</code>.</li>
</ul>
<p>Kortkoden kopieras enkelt från kolumnen <strong>Kortkod</strong> under <strong>maca DownList → Listor</strong>.</p>

<h2>Blockredigeraren</h2>
<p>Sök efter <strong>maca DownList List</strong>, välj en lista (eller alla listor) och rutnäts- eller listlayout.</p>
<p>För full bredd i blockteman (t.ex. Twenty Twenty-Four): använd Shortcode-block eller Group → Full bredd.</p>

<h2>Ladda upp filer</h2>
<p>På filredigeringssidan använder du <strong>Välj tumnagel</strong> och <strong>Välj fil</strong> / <strong>Byt fil</strong> via WordPress mediabibliotek. Maximal uppladdningsstorlek följer serverns och WordPress inställningar och visas under nedladdningsfältet.</p>
<p>Valfritt fält <strong>Mer information URL</strong> lägger till en knapp med extern länk. <strong>Sorteringsordning</strong> styr ordningen inom listan (lägre tal först).</p>

<h2>PDF-filer</h2>
<p>Om nedladdningsfilen är en PDF visas <strong>Visa</strong> (öppnas i webbläsaren) och <strong>Ladda ner</strong> (sparar filen). Övriga filtyper har en nedladdningsknapp. Länkarna är spårade via pluginet.</p>

<h2>Filtyp på webbplatsen</h2>
<p>På webbplatsen visas filtyp (t.ex. PDF, Word-dokument) med ikon under beskrivningstexten.</p>

<h2>Inställningar</h2>
<p>Under <strong>maca DownList → Inställningar</strong> väljer du standardlayout (rutnät eller lista) och kan aktivera den valfria raden <strong>Powered by maca DownList</strong> under fillistorna.</p>

<h2>Språk</h2>
<p>maca DownList finns på engelska samt svenska, danska, norska, finska, tyska, franska och spanska. WordPress laddar rätt <code>.mo</code>-fil från <code>languages/</code> utifrån webbplatsens språk (<strong>Inställningar → Allmänt</strong>).</p>
<p>Denna guide visas på ditt <strong>användarspråk</strong> i wp-admin. Använd språklänkarna ovan för att läsa guiden på ett annat språk.</p>
