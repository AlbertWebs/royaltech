<?php

namespace App\Services;

class MerchantFeed
{
    public function inspect(object $product, string $base): array
    {
        $clean = fn ($value) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $value), ENT_QUOTES, 'UTF-8')));
        $title = $clean($product->name ?? '');
        $description = $clean($product->content ?? '');
        $brand = $clean($product->brand ?? '');
        $slug = trim((string) ($product->slung ?? ''));
        $image = trim((string) ($product->image_one ?? ''));
        $condition = match (strtolower(trim((string) ($product->pro_condition ?? '')))) {
            'new' => 'new',
            'ex-uk', 'used', 'second hand' => 'used',
            'refurbished' => 'refurbished',
            default => '',
        };
        $availability = match (strtolower(trim((string) ($product->stock ?? '')))) {
            'in stock' => 'in_stock',
            'out of stock' => 'out_of_stock',
            default => '',
        };
        $price = $product->price ?? null;
        $gtin = trim((string) ($product->gtin ?? ''));
        $mpn = $clean($product->mpn ?? '');
        $noIdentifiers = isset($product->identifier_exists) && !(bool) $product->identifier_exists;
        $issues = [];
        $warnings = [];
        if (!$title || mb_strlen($title) > 150) $issues[] = 'Title missing or over 150 characters';
        if (!$description || mb_strlen($description) > 5000) $issues[] = 'Description missing or over 5,000 characters';
        if (!$slug) $issues[] = 'Product URL slug missing';
        if (!$image || $image === '0' || basename($image) !== $image) $issues[] = 'Main image missing or invalid';
        elseif (!is_file(public_path('uploads/products/'.$image))) $issues[] = 'Main image file not found';
        elseif (($size = @getimagesize(public_path('uploads/products/'.$image))) && min($size[0], $size[1]) < 500) $warnings[] = 'Main image below 500 × 500 pixels';
        elseif (!$size) $issues[] = 'Main image is unreadable';
        if (!is_numeric($price) || (float) $price <= 0) $issues[] = 'Valid price missing';
        if (!$availability) $issues[] = 'Stock status missing or unknown';
        if (!$condition) $issues[] = 'Condition missing or unknown';
        if ($gtin && !$this->validGtin($gtin)) $issues[] = 'GTIN format or checksum invalid';
        if ($condition === 'new' && !$brand && !$noIdentifiers) $issues[] = 'Brand missing';
        if ($noIdentifiers && ($gtin || $mpn)) $issues[] = 'Identifier exists conflicts with GTIN or MPN';
        if (!$gtin && !$noIdentifiers && !($brand && $mpn)) $warnings[] = 'Verify GTIN or brand and MPN; confirm if identifiers do not exist';
        $row = [
            'id' => 'RT-'.$product->id,
            'title' => $title,
            'description' => $description,
            'link' => rtrim($base, '/').'/e-commerce/product/'.rawurlencode($slug),
            'image_link' => rtrim($base, '/').'/uploads/products/'.rawurlencode($image),
            'availability' => $availability,
            'price' => is_numeric($price) ? number_format((float) $price, 2, '.', '').' KES' : '',
            'condition' => $condition,
            'brand' => $brand,
            'gtin' => $gtin,
            'mpn' => $mpn,
            'identifier_exists' => $noIdentifiers ? 'no' : '',
        ];

        return compact('row', 'issues', 'warnings');
    }

    public function validGtin(string $gtin): bool
    {
        if (!preg_match('/^(?:\d{8}|\d{12}|\d{13}|\d{14})$/', $gtin)) return false;
        $digits = array_reverse(str_split(substr($gtin, 0, -1)));
        $sum = 0;
        foreach ($digits as $i => $digit) $sum += (int) $digit * ($i % 2 === 0 ? 3 : 1);

        return (10 - $sum % 10) % 10 === (int) substr($gtin, -1);
    }
}
