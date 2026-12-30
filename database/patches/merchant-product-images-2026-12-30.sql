-- RoyalTech Merchant Center report, 30 December 2026.
-- Both replacement files are already hosted under /uploads/products/.
-- Only update the original listings and gallery slots checked against the report.
START TRANSACTION;

UPDATE products
SET image_one = 'HP-EliteBook-840-G9-NoteBook-1.webp'
WHERE id = 134
  AND slung = 'hp-840-g9-12th-gen-core-i7-16gb-512ssd'
  AND image_one = 'images.jpeg';

-- Promote the larger convertible view and retain the open laptop in the gallery.
UPDATE products
SET image_one = 'probook-1.jpg', image_two = 'probo-ff-1-600x450.jpg'
WHERE id = 138
  AND slung = 'hp-probook-11-g6-x360-ee-core-i5-10th-gen-8gb-ram-256gb-ssd-116-touchscreen-display-ex-uk'
  AND image_one = 'probo-ff-1-600x450.jpg'
  AND image_two = 'probook-1.jpg';

COMMIT;

SELECT id, name, image_one FROM products WHERE id IN (134, 138) ORDER BY id;
