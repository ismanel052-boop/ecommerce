
<div class="row">
<?php foreach ($produits as $p): ?>
    <div class="item">
        <img src="/images/<?= htmlspecialchars($p['photo']) ?>"
             alt="<?= htmlspecialchars($p['nom']) ?>">
        <h4><?= htmlspecialchars($p['nom']) ?></h4>
        <div class="stars">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="fa <?= $i <= $p['note'] ? 'fa-star' : 'fa-star-o' ?>"></i>
            <?php endfor; ?>
        </div>
        <span class="price"><?= number_format($p['prix'], 2) ?> €</span>
    </div>
<?php endforeach; ?>
</div>