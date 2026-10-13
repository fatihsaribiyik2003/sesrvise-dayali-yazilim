"""Read-only SEO checks against a running development server.

Usage: python tests/seo_smoke.py http://127.0.0.1:8000
Does not submit forms or modify application data.
"""
import json
import sys
import unittest
from html.parser import HTMLParser
from urllib.error import HTTPError
from urllib.parse import urlsplit
from urllib.request import build_opener, HTTPRedirectHandler
from xml.etree import ElementTree

BASE = (sys.argv.pop(1) if len(sys.argv) > 1 else 'http://127.0.0.1:8000').rstrip('/')

class NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

def fetch(path):
    try:
        response = build_opener(NoRedirect).open(BASE + path, timeout=30)
    except HTTPError as response_error:
        response = response_error
    return response.status, response.headers, response.read().decode('utf-8')

class Page(HTMLParser):
    def __init__(self, html):
        super().__init__()
        self.titles, self.meta, self.canonicals, self.schemas = [], {}, [], []
        self.title_text = self.schema_text = None
        self.lang = None
        self.feed(html)

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        if tag == 'html': self.lang = attrs.get('lang')
        if tag == 'title': self.title_text = ''
        if tag == 'meta': self.meta[attrs.get('name', attrs.get('property'))] = attrs.get('content')
        if tag == 'link' and attrs.get('rel') == 'canonical': self.canonicals.append(attrs['href'])
        if tag == 'script' and attrs.get('type') == 'application/ld+json': self.schema_text = ''

    def handle_data(self, data):
        if self.title_text is not None: self.title_text += data
        if self.schema_text is not None: self.schema_text += data

    def handle_endtag(self, tag):
        if tag == 'title' and self.title_text is not None:
            self.titles.append(self.title_text.strip())
            self.title_text = None
        if tag == 'script' and self.schema_text is not None:
            self.schemas.append(json.loads(self.schema_text))
            self.schema_text = None

class SeoSmokeTest(unittest.TestCase):
    def test_sitemap_pages_are_accessible_with_unique_metadata(self):
        status, headers, xml = fetch('/sitemap.xml')
        self.assertEqual(status, 200)
        self.assertIn('application/xml', headers['Content-Type'])
        urls = [n.text for n in ElementTree.fromstring(xml).findall('{*}url/{*}loc')]
        self.assertEqual(len(urls), len(set(urls)))
        self.assertTrue(any('/urunler/' in url for url in urls))
        titles = set()
        for url in urls:
            with self.subTest(url=url):
                self.assertEqual(urlsplit(url).netloc, urlsplit(BASE).netloc)
                status, _, html = fetch(urlsplit(url).path or '/')
                self.assertEqual(status, 200)
                page = Page(html)
                self.assertEqual(len(page.titles), 1)
                self.assertTrue(page.titles[0])
                self.assertNotIn(page.titles[0], titles)
                titles.add(page.titles[0])
                self.assertTrue(page.meta.get('description'))
                self.assertEqual(page.canonicals, [url])
                self.assertEqual(page.lang, 'tr')
                if '/urunler/' in url:
                    product = next(s for s in page.schemas if s['@type'] == 'Product')
                    self.assertEqual(product['offers']['url'], url)
                    self.assertEqual(product['offers']['priceCurrency'], 'TRY')
                    self.assertGreaterEqual(float(product['offers']['price']), 0)
                    self.assertNotIn('aggregateRating', product)

    def test_old_catalog_redirect_is_permanent(self):
        status, headers, _ = fetch('/urunlerimiz')
        self.assertEqual(status, 301)
        self.assertEqual(urlsplit(headers['Location']).path, '/urunler')

    def test_unknown_product_is_not_indexable_content(self):
        self.assertEqual(fetch('/urunler/seo-kontrol-olmayan-urun')[0], 404)

    def test_robots_references_current_sitemap(self):
        status, _, body = fetch('/robots.txt')
        self.assertEqual(status, 200)
        self.assertIn('Sitemap: '+BASE+'/sitemap.xml', body)
        self.assertNotIn('run.app', body)

    def test_tracking_parameters_do_not_change_canonical(self):
        status, _, html = fetch('/?utm_source=seo-test')
        self.assertEqual(status, 200)
        self.assertEqual(Page(html).canonicals, [BASE])

    def test_checkout_is_noindex(self):
        status, _, html = fetch('/odeme')
        self.assertEqual(status, 200)
        self.assertIn('noindex', Page(html).meta.get('robots', ''))

if __name__ == '__main__':
    unittest.main()
