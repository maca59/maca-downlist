<?php
/**
 * Spanish admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Inicio rápido</h2>
<ol>
	<li>Ve a <strong>maca DownList → Listas</strong> y crea una o más listas.</li>
	<li>Ve a <strong>maca DownList → Añadir nuevo</strong> y crea un archivo: título, descripción, miniatura y archivo de descarga.</li>
	<li>Asigna cada archivo a al menos una lista.</li>
	<li>Publica el archivo y coloca el shortcode o bloque en una página.</li>
</ol>

<h2>Títulos de lista</h2>
<p>En <strong>maca DownList → Listas</strong>, define <strong>Título visible</strong> e <strong>Texto introductorio</strong> opcionales. Título vacío = nombre de la lista.</p>

<h2>Shortcode</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Sin <code>list</code> (o con <code>list="all"</code>): todas las listas agrupadas.</p>
<pre><code>[maca_downlist list="tu-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — Slug o ID del término.</li>
	<li><strong>layout</strong> — <code>grid</code> o <code>list</code>.</li>
	<li><strong>limit</strong> — Máximo de archivos (<code>-1</code> = todos).</li>
	<li><strong>heading</strong> — <code>yes</code> o <code>no</code>.</li>
</ul>

<h2>Editor de bloques</h2>
<p>Busca <strong>maca DownList List</strong>, elige lista y diseño.</p>

<h2>Subir archivos</h2>
<p>Usa <strong>Seleccionar miniatura</strong> y <strong>Seleccionar archivo</strong> / <strong>Reemplazar archivo</strong> en la biblioteca de medios. <strong>URL de más información</strong> y <strong>Orden</strong> opcionales.</p>

<h2>Archivos PDF</h2>
<p>En PDF: <strong>Ver</strong> y <strong>Descargar</strong>. Otros tipos: un botón de descarga.</p>

<h2>Tipo de archivo en el sitio</h2>
<p>El tipo de archivo se muestra con icono bajo la descripción.</p>

<h2>Ajustes</h2>
<p>En <strong>maca DownList → Ajustes</strong>: diseño predeterminado y línea opcional <strong>Powered by maca DownList</strong>.</p>

<h2>Idiomas</h2>
<p>maca DownList está disponible en ocho idiomas. WordPress carga el archivo <code>.mo</code> correspondiente.</p>
<p>Esta guía se muestra en tu <strong>idioma de usuario</strong> en wp-admin.</p>
