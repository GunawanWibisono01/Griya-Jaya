<?php
use App\Core\Helpers;

/** @var array $item */
/** @var array $favIds */
$statusMeta = Helpers::statusMeta('property_statuses', $item['status'] ?? 'available');
$isSaved = in_array((int) $item['id'], $favIds ?? [], true);
?>
<article class="property-card fade-up">
    <div class="property-card-media">
        <a href="/properti/<?= Helpers::e($item['slug']) ?>" class="d-block w-100 h-100">
            <img src="<?= Helpers::e($item['main_image']) ?>" alt="<?= Helpers::e($item['title']) ?>" loading="lazy">
        </a>
        <div class="property-card-badges">
            <span class="gj-status <?= Helpers::e($statusMeta['badge']) ?>"><?= Helpers::e($statusMeta['label']) ?></span>
            <?php if (!empty($item['certificate'])): ?>
                <span class="gj-tag-dark"><?= Helpers::e($item['certificate']) ?></span>
            <?php endif; ?>
        </div>
        <button type="button"
                class="property-fav-btn js-fav-toggle <?= $isSaved ? 'is-saved' : '' ?>"
                data-property-id="<?= (int) $item['id'] ?>"
                aria-label="Simpan ke favorit"
                title="Simpan ke favorit">
            <i class="bi <?= $isSaved ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
        </button>
    </div>

    <div class="property-card-body">
        <div class="property-card-category"><?= Helpers::e($item['category']) ?> &middot; <?= Helpers::e($item['code']) ?></div>
        <h3 class="property-card-title">
            <a href="/properti/<?= Helpers::e($item['slug']) ?>"><?= Helpers::e($item['title']) ?></a>
        </h3>
        <div class="property-card-location">
            <i class="bi bi-geo-alt me-1"></i><?= Helpers::e($item['location_district']) ?>, <?= Helpers::e($item['location_city']) ?>
        </div>

        <div class="property-card-price">
            <?= Helpers::rupiah($item['price']) ?>
        </div>

        <div class="property-card-specs">
            <span title="Kamar Tidur"><i class="bi bi-door-open"></i> <?= (int) $item['bedrooms'] ?> KT</span>
            <span title="Kamar Mandi"><i class="bi bi-droplet"></i> <?= (int) $item['bathrooms'] ?> KM</span>
            <span title="Luas Tanah"><i class="bi bi-aspect-ratio"></i> LT <?= (int) $item['land_area'] ?>m²</span>
            <span title="Luas Bangunan"><i class="bi bi-building"></i> LB <?= (int) $item['building_area'] ?>m²</span>
        </div>
    </div>
</article>
