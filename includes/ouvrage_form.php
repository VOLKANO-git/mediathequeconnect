<?php
$checked = is_array($old['categories'] ?? null) ? array_map('intval', $old['categories']) : [];
?>
<form method="post">
    <p><label>Titre <input name="titre" value="<?= h($old['titre'] ?? '') ?>" required></label></p>
    <p><label>Auteur <input name="auteur" value="<?= h($old['auteur'] ?? '') ?>" required></label></p>
    <p><label>ISBN <input name="isbn" value="<?= h($old['isbn'] ?? '') ?>" required></label></p>
    <p><label>Année <input type="number" name="annee_publication" value="<?= h((string) ($old['annee_publication'] ?? '')) ?>"></label></p>
    <p><label>Exemplaires <input type="number" name="nb_exemplaires" min="0" value="<?= h((string) ($old['nb_exemplaires'] ?? '')) ?>" required></label></p>

    <fieldset>
        <legend>Catégories</legend>
        <?php foreach ($categories as $c): ?>
            <label>
                <input type="checkbox" name="categories[]" value="<?= (int) $c['id'] ?>"
                    <?= in_array((int) $c['id'], $checked, true) ? 'checked' : '' ?>>
                <?= h($c['libelle']) ?>
            </label>
        <?php endforeach; ?>
    </fieldset>

    <button type="submit"><?= h($submitLabel) ?></button>
</form>