<?php
// $$$$$ Carselect refresh vehicle tile: one ws_cars record rendered as a selectable card.
// The tile only marks the cabin as chosen (carselectSelect) and never posts or navigates: step 3 is
// reached exclusively through the summary rail's "Continue to passenger details" button, which still
// runs the legacy data-id + select_car(id) AJAX task.
$vehicle = is_array($vehicle ?? null) ? $vehicle : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
$className = (string) ($vehicle['class_name'] ?? '');
$vehicleName = (string) ($vehicle['vehicle_name'] ?? '');
$categoryName = (string) ($vehicle['category_name'] ?? '');
$imageUrl = (string) ($vehicle['image_url'] ?? '');
$capacity = (int) ($vehicle['capacity'] ?? 0);
$luggage = (int) ($vehicle['luggage'] ?? 0); // $$$$$ Luggage stays numeric in storage and booking; only this line formats it.
$price = (string) ($vehicle['price_display'] ?? '');
$vehicleId = (int) ($vehicle['id'] ?? 0);
$textHtml = (string) ($vehicle['text_html'] ?? ''); // $$$$$ Same raw-output policy as templates/carselect.php line 40.
$features = is_array($vehicle['features'] ?? null) ? $vehicle['features'] : [];
$badge = is_array($vehicle['badge'] ?? null) ? $vehicle['badge'] : [];
$isSelected = !empty($isSelected); // $$$$$ The controller default-selects one cabin so the rail and tiles agree on load.
$ariaLabel = trim($className . ' ' . $vehicleName) !== '' ? $className . ' — ' . $vehicleName : grandlane_carselect_term_value($content, 'select_vehicle', 'Select this vehicle');
?>
<article class="gl-carselect-card<?= $isSelected ? ' is-selected' : ''; ?>" data-carselect-card data-carselect-id="<?= $vehicleId; ?>" data-carselect-name="<?= htmlspecialchars($className, ENT_QUOTES, 'UTF-8'); ?>" data-carselect-price="<?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?>"<?= $isSelected ? ' data-carselect-selected="true"' : ''; ?>>
    <?php /* $$$$$ "Most requested" / "Quiet arrival" tag commented out on request for every vehicle card.
       Nothing was deleted: the markup and the controller-resolved $badge payload stay in place, so the
       tag returns by uncommenting below. The vehicle_badges map in config/carselect-refresh-content.php
       is intentionally left untouched for the same reason.
    <?php if (!empty($badge['label'])): ?>
    <span class="gl-carselect-card__badge"><?= grandlane_carselect_icon((string) ($badge['icon'] ?? 'star'), 13); ?> <?= htmlspecialchars((string) $badge['label'], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?>
    */ ?>
    <button type="button" class="gl-carselect-card__tap" aria-pressed="<?= $isSelected ? 'true' : 'false'; ?>" aria-label="<?= htmlspecialchars($ariaLabel, ENT_QUOTES, 'UTF-8'); ?>" data-id="<?= $vehicleId; ?>" onclick="carselectSelect(<?= $vehicleId; ?>)">
        <span class="gl-carselect-card__media">
            <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($ariaLabel, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" width="800" height="500">
            <span class="gl-carselect-card__mark"><?= grandlane_carselect_icon('check', 14); ?></span>
        </span>
        <span class="gl-carselect-card__body">
            <div class="gl-carselect-card__intro">
                <span class="gl-carselect-card__head">
                    <span class="gl-carselect-card__names">
                        <span class="gl-carselect-card__class"><?= htmlspecialchars($className, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php 
                        /*
                        if ($vehicleName !== ''): ?><span class="gl-carselect-card__model"><?= htmlspecialchars($vehicleName, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; 
                        */
                        ?>
                    </span>
                    <?php if ($price !== ''): ?><span class="gl-carselect-card__price"><?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
                </span>
                <?php 
                if ($vehicleName !== ''): ?>
                    <span class="gl-carselect-card__model"><?= htmlspecialchars($vehicleName, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif;?>
    
                <?php if ($capacity > 0 || $luggage > 0 || $categoryName !== ''): ?>
                    <span class="gl-carselect-card__specs">
                        <?php if ($capacity > 0): ?><span><?= grandlane_carselect_icon('users', 14); ?> <?= $capacity; ?> <?= grandlane_carselect_term($content, 'guests', 'guests'); ?></span><?php endif; ?>
                        <?php if ($luggage > 0): ?><span><?= grandlane_carselect_icon('luggage', 14); ?> <?= $luggage; ?> <?= grandlane_carselect_term($content, 'bags', 'bags'); ?></span><?php endif; ?>
                        <?php 
                            /* 
                            if ($categoryName !== ''): ?><span><?= grandlane_carselect_icon('car', 14); ?> <?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; 
                            */
                        ?>
                    </span>
                <?php endif; ?>
            </div>
            
            
            <?php if (!empty($features)): ?>
            <span class="gl-carselect-card__features">
                <?php foreach ($features as $feature): ?><span class="gl-carselect-card__feature"><?= grandlane_carselect_icon('check', 13); ?> <span><?= htmlspecialchars((string) $feature, ENT_QUOTES, 'UTF-8'); ?></span></span><?php endforeach; ?>
            </span>
            <?php endif; ?>
            <?php /* $$$$$ "All-inclusive prices:" note commented out on request for every vehicle card.
               The price_note term (MSG_ALL_GTSCU72) and its dictionary value stay in
               config/carselect-refresh-content.php, so the line returns by uncommenting below.
            <?php if ($price !== ''): ?><span class="gl-carselect-card__note"><?= grandlane_carselect_term($content, 'price_note', ''); ?></span><?php endif; ?>
            */ ?>
        </span>
    </button>
    <?php
    /* 
    if (trim($textHtml) !== ''): ?>
    <div class="gl-carselect-card__details"><ul><?= $textHtml; ?></ul></div>
    <?php endif; ?>
    <button type="button" class="gl-carselect-card__cta" tabindex="-1" aria-hidden="true" data-id="<?= $vehicleId; ?>" onclick="carselectSelect(<?= $vehicleId; ?>)"><?= grandlane_carselect_term($content, 'select_button', 'Select this car'); ?> <?= grandlane_carselect_icon('arrow-right', 14); ?></button>
    <?php 
    */
    ?>
</article>
