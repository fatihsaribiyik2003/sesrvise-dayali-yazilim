<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($pages as $page)
        <url>
            <loc>{{ $page }}</loc>
        </url>
    @endforeach

    @foreach ($universities as $uni)
        <url>
            <loc>{{ route("university-detail", ["slug" => $uni->slug]) }}</loc>
        </url>
    @endforeach
    @foreach ($products as $product)
        <url>
            <loc>{{ route("product-detail", ["slug" => $product->slug]) }}</loc>
            @if ($product->updated_at)
                <lastmod>{{ $product->updated_at->toAtomString() }}</lastmod>
            @endif
        </url>
    @endforeach
</urlset>
