<?= '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc><?= base_url()?></loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc><?= base_url(ABOUT_US_SLUG)?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc><?= base_url(CONTACT_US_SLUG)?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc><?= base_url(PRIVACY_POLICY_SLUG)?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc><?= base_url(SHIPPING_POLICY_SLUG)?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc><?= base_url(REFUND_POLICY_SLUG)?></loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>

    <?php foreach($categories as $category): ?>
    <url>
        <loc><?= base_url('category/' . $category->link); ?></loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <?php endforeach; ?>

    <?php foreach($products as $product): ?>
    <url>
        <loc><?= base_url($product->model.'.html'); ?></loc>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    <?php endforeach; ?>
</urlset>