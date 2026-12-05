<?php
/**
 * Title: Stack (PT)
 * Slug: tiagosoares/stack-pt
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"section","anchor":"stack","className":"site-section","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"layout":{"type":"constrained"}} -->
<section id="stack" class="wp-block-group site-section" style="padding-top:5rem;padding-bottom:5rem">
<!-- wp:heading {"className":"section-title"} -->
<h2 class="wp-block-heading section-title">Stack</h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"card"} -->
<div class="wp-block-group card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">WordPress</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"tags"} -->
<ul class="wp-block-list tags">
<!-- wp:list-item -->
<li>Block themes</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>theme.json</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Gutenberg blocks</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>ACF</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>WooCommerce</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>LMS</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>WP-CLI</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"card"} -->
<div class="wp-block-group card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Código e fluxo de trabalho</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"tags"} -->
<ul class="wp-block-list tags">
<!-- wp:list-item -->
<li>PHP</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>MySQL</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>HTML</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>CSS</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>JavaScript</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Git</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Figma</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Ágil</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Claude</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Cursor</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Gemini</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"card"} -->
<div class="wp-block-group card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Qualidade</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"tags"} -->
<ul class="wp-block-list tags">
<!-- wp:list-item -->
<li>Core Web Vitals</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>WCAG</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>SEO técnico</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Lighthouse</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>CrUX</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>GEO</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Correção de pentest</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"card"} -->
<div class="wp-block-group card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Infraestrutura</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"tags"} -->
<ul class="wp-block-list tags">
<!-- wp:list-item -->
<li>Ubuntu</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Nginx</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Apache</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>AWS EC2</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Google Cloud</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Cloudflare</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Docker</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Monitoramento e alertas</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Backups automáticos</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"className":"meta","style":{"spacing":{"margin":{"top":"4rem"}}}} -->
<h3 class="wp-block-heading meta" style="margin-top:4rem">Como este site roda</h3>
<!-- /wp:heading -->

<!-- wp:html -->
<pre class="terminal" tabindex="0" aria-label="Caminho de uma requisição até este site"><span class="t-prompt">$</span> curl -sI https://tiagosoares.dev
<span class="t-dim">  visitante</span>
<span class="t-dim">    └─▶</span> <span class="t-key">Cloudflare</span>   DNS · TLS 1.3 (Full strict) · HTTP/3 · Brotli · edge cache
<span class="t-dim">      └─▶</span> <span class="t-key">AWS EC2</span>    Ubuntu 24.04 LTS
<span class="t-dim">        └─▶</span> <span class="t-key">Nginx</span>    → PHP-FPM 8.3 + OPcache → MySQL 8.0
<span class="t-dim">          └─▶</span> <span class="t-key">WordPress</span> block theme próprio · sem plugins · conteúdo versionado no Git</pre>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
