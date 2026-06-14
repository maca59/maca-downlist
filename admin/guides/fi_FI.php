<?php
/**
 * Finnish admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Pika-aloitus</h2>
<ol>
	<li>Siirry <strong>maca DownList → Listat</strong> ja luo yksi tai useampi lista.</li>
	<li>Siirry <strong>maca DownList → Lisää uusi</strong> ja luo tiedosto: otsikko, kuvaus, pikkukuva ja lataustiedosto.</li>
	<li>Liitä jokainen tiedosto vähintään yhteen listaan.</li>
	<li>Julkaise tiedosto ja lisää shortcode tai lohko sivulle.</li>
</ol>

<h2>Listan otsikot</h2>
<p><strong>maca DownList → Listat</strong>: valinnainen <strong>Näyttöotsikko</strong> ja <strong>Esittelyteksti</strong>. Tyhjä otsikko = listan nimi.</p>

<h2>Shortcode</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Ilman <code>list</code> (tai <code>list="all"</code>): kaikki listat ryhmiteltynä.</p>
<pre><code>[maca_downlist list="listasi-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — Listan slug tai term-ID.</li>
	<li><strong>layout</strong> — <code>grid</code> tai <code>list</code>.</li>
	<li><strong>limit</strong> — Tiedostojen enimmäismäärä (<code>-1</code> = kaikki).</li>
	<li><strong>heading</strong> — <code>yes</code> tai <code>no</code>.</li>
</ul>

<h2>Lohkoeditori</h2>
<p>Etsi <strong>maca DownList List</strong>, valitse lista ja asettelu.</p>

<h2>Tiedostojen lataus</h2>
<p><strong>Valitse pikkukuva</strong> ja <strong>Valitse tiedosto</strong> / <strong>Vaihda tiedosto</strong> WordPressin mediakirjastosta. Valinnainen <strong>Lisätietojen URL</strong> ja <strong>Järjestys</strong>.</p>

<h2>PDF-tiedostot</h2>
<p>PDF: <strong>Näytä</strong> ja <strong>Lataa</strong>. Muut tyypit: yksi latauspainike.</p>

<h2>Tiedostotyyppi sivustolla</h2>
<p>Tiedostotyyppi ikonilla kuvauksen alla.</p>

<h2>Asetukset</h2>
<p><strong>maca DownList → Asetukset</strong>: oletusasettelu ja valinnainen <strong>Powered by maca DownList</strong> -teksti.</p>

<h2>Kielet</h2>
<p>maca DownList on saatavilla kahdeksalla kielellä. WordPress lataa oikean <code>.mo</code>-tiedoston.</p>
<p>Tämä opas näytetään <strong>käyttäjäkielelläsi</strong> wp-adminissa.</p>
