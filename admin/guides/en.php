<?php
/**
 * English admin guide (WordPress.org build).
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;
?>
<h2>Quick start</h2>
<ol>
	<li>Go to <strong>maca DownList → Lists</strong> and create one or more lists (e.g. Brochures, Software).</li>
	<li>Go to <strong>maca DownList → Add New</strong> and create a file: title, description, thumbnail, and download file.</li>
	<li>Assign each file to at least one list on the edit screen.</li>
	<li>Publish the file and add the shortcode or block to a page.</li>
</ol>

<h2>List headings</h2>
<p>Under <strong>maca DownList → Lists</strong>, set an optional <strong>Display heading</strong> and <strong>Intro text</strong> when creating or editing a list. If the heading is empty, the list name is used on the site.</p>

<h2>Shortcode</h2>
<pre><code>[maca_downlist layout="list" heading="yes"]</code></pre>
<p>Without <code>list</code> (or with <code>list="all"</code>): every list is shown grouped with its heading and files.</p>
<pre><code>[maca_downlist list="your-list-slug" layout="grid" limit="-1" heading="yes"]</code></pre>
<ul>
	<li><strong>list</strong> — List slug or term ID. Omit to show all lists.</li>
	<li><strong>layout</strong> — <code>grid</code> (default) or <code>list</code>.</li>
	<li><strong>limit</strong> — Maximum files (<code>-1</code> = all).</li>
	<li><strong>heading</strong> — <code>yes</code> (default) or <code>no</code>.</li>
</ul>
<p>Copy the shortcode from the <strong>Shortcode</strong> column on <strong>maca DownList → Lists</strong>.</p>

<h2>Block editor</h2>
<p>Search for <strong>maca DownList List</strong>, choose a list (or all lists), and pick grid or list layout.</p>
<p>For full width in block themes (e.g. Twenty Twenty-Four), use a Shortcode block or Group → Full width.</p>

<h2>Uploading files</h2>
<p>On the file edit screen, use <strong>Select thumbnail</strong> and <strong>Select file</strong> / <strong>Replace file</strong> via the WordPress Media Library. The maximum upload size follows your server and WordPress limits and is shown under the download field.</p>
<p>Optional <strong>More information URL</strong> adds an external link button. <strong>Sort order</strong> controls order within a list (lower numbers first).</p>

<h2>PDF files</h2>
<p>When the download file is a PDF, visitors see <strong>View</strong> (opens in the browser) and <strong>Download</strong> (saves the file). Other file types show a download button. Links are tracked through the plugin.</p>

<h2>File type on the site</h2>
<p>On the front end, each file shows its type (e.g. PDF, Word document) with an icon below the description text.</p>

<h2>Settings</h2>
<p>Under <strong>maca DownList → Settings</strong>, choose the default layout (grid or list) and optionally enable the <strong>Powered by maca DownList</strong> line below file lists.</p>

<h2>Languages</h2>
<p>maca DownList includes English plus Swedish, Danish, Norwegian, Finnish, German, French, and Spanish. WordPress loads the matching <code>.mo</code> file from <code>languages/</code> based on your site language (<strong>Settings → General</strong>).</p>
<p>This guide is shown in your <strong>user profile language</strong> in wp-admin. Use the language links above to read the guide in another language.</p>
