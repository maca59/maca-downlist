<?php
/**
 * French admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Démarrage rapide</h2>
<ol>
	<li>Allez dans <strong>maca DownList → Listes</strong> et créez une ou plusieurs listes.</li>
	<li>Allez dans <strong>maca DownList → Ajouter</strong> et créez un fichier : titre, description, miniature et fichier de téléchargement.</li>
	<li>Assignez chaque fichier à au moins une liste.</li>
	<li>Publiez le fichier et placez le shortcode ou le bloc sur une page.</li>
</ol>

<h2>Titres de liste</h2>
<p><strong>maca DownList → Listes</strong> : <strong>Titre d'affichage</strong> et <strong>Texte d'intro</strong> optionnels. Titre vide = nom de la liste.</p>

<h2>Shortcode</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Sans <code>list</code> (ou avec <code>list="all"</code>) : toutes les listes groupées.</p>
<pre><code>[maca_downlist list="votre-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — Slug ou ID du terme.</li>
	<li><strong>layout</strong> — <code>grid</code> ou <code>list</code>.</li>
	<li><strong>limit</strong> — Nombre max. de fichiers (<code>-1</code> = tous).</li>
	<li><strong>heading</strong> — <code>yes</code> ou <code>no</code>.</li>
</ul>

<h2>Éditeur de blocs</h2>
<p>Recherchez <strong>maca DownList List</strong>, choisissez la liste et la mise en page.</p>

<h2>Téléverser des fichiers</h2>
<p><strong>Sélectionner la miniature</strong> et <strong>Sélectionner le fichier</strong> / <strong>Remplacer le fichier</strong> via la médiathèque WordPress. <strong>URL d'informations</strong> et <strong>Ordre de tri</strong> optionnels.</p>

<h2>Fichiers PDF</h2>
<p>Pour un PDF : <strong>Voir</strong> et <strong>Télécharger</strong>. Autres types : un bouton de téléchargement.</p>

<h2>Type de fichier sur le site</h2>
<p>Le type de fichier s'affiche avec une icône sous la description.</p>

<h2>Réglages</h2>
<p><strong>maca DownList → Réglages</strong> : mise en page par défaut et ligne <strong>Powered by maca DownList</strong> optionnelle.</p>

<h2>Langues</h2>
<p>maca DownList est disponible en huit langues. WordPress charge le fichier <code>.mo</code> adapté.</p>
<p>Ce guide s'affiche dans votre <strong>langue utilisateur</strong> dans wp-admin.</p>
