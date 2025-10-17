<?php foreach ($jokes as $joke): ?>
    <blockquote>
        <div class="joke-content">
            <?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?>
        </div>

        <?php if (!empty($joke['image'])): ?>
            <div class="joke-image">
                <img src="images/<?= htmlspecialchars($joke['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Joke image" style="max-width:200px; display:block; margin-top:8px;">
            </div>
        <?php endif; ?>

        <div class="joke-date" style="color:#666; font-size:0.9em; margin-top:6px;">Date: <?= htmlspecialchars($joke['jokedate'], ENT_QUOTES, 'UTF-8') ?></div>

        <form action="deletejoke.php" method="post" style="margin-top:8px;">
            <input type="hidden" name="id" value="<?=$joke['id']?>">
            <input type="submit" value="Delete">
        </form>
    </blockquote>
<?php endforeach; ?>

