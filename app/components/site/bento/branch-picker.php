<?php if (!$branches) {
    return;
} ?>
      <fieldset class="branch full">
        <legend>Branch</legend>
<?php foreach ($branches as $i => $b): ?>
        <label>
          <input type="radio" name="branch" value="<?= e($b['name']) ?>" required<?= count($branches) === 1 ? ' checked' : '' ?>>
          <span class="branch__ico"><i class="fa-solid fa-<?= $i === 0 ? 'hospital' : 'house-medical' ?>"></i></span>
          <span class="branch__txt"><b><?= e($b['name']) ?></b><?= e($b['address']) ?></span>
          <i class="fa-solid fa-circle-check branch__tick" aria-hidden="true"></i>
        </label>
<?php endforeach; ?>
      </fieldset>
