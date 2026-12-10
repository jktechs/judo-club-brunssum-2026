<?php snippet('header') ?>
    <style>
    .form-row {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .form-row label {
        width: fit-content;
        flex-shrink: 0;
        margin-bottom: 0;
    }

    .form-row input {
        flex: 1;
        margin-bottom: 0;
    }
    </style>
    <main class="main">
      <article>
        <h1><?= $page->title()->html() ?></h1>
      </article>
      <?php if ($success): ?>
        <article>
          <div class="alert success">
              <p><?= $success ?></p>
          </div>
        </article>
      <?php else: ?>
      <?php if (isset($alert['error'])): ?>
        <article>
          <div><?= $alert['error'] ?></div>
        </article>
      <?php endif ?>
      <form method="post" action="<?= $page->url() ?>">
        <article>
            <h3> <?= t("member_section") ?>: </h3>
            <div class="honeypot">
                <label for="website">Website <abbr title="required">*</abbr></label>
                <input type="url" id="website" name="website" tabindex="-1">
            </div>
            <fieldset class="grid">
              <div class="form-row">
                <label for="first-name" style="min-width: fit-content">
                    <?= t("first_name") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="first-name" name="first-name" value="<?= esc($data['first-name'] ?? '', 'attr') ?>" required>
                <?= isset($alert['first-name']) ? '<span class="alert error">' . esc($alert['first-name']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="initials">
                     <?= t("initials") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="initials" name="initials" value="<?= esc($data['initials'] ?? '', 'attr') ?>" required>
                <?= isset($alert['initials']) ? '<span class="alert error">' . esc($alert['initials']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="last-name">
                    <?= t("last_name") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="last-name" name="last-name" value="<?= esc($data['last-name'] ?? '', 'attr') ?>" required>
                <?= isset($alert['last-name']) ? '<span class="alert error">' . esc($alert['last-name']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="birth-date">
                    <?= t("birth_date") ?> <abbr title="required">*</abbr>
                </label>
                <input type="date" id="birth-date" name="birth-date" value="<?= esc($data['birth-date'] ?? '', 'attr') ?>" required>
                <?= isset($alert['birth-date']) ? '<span class="alert error">' . esc($alert['birth-date']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="gender">
                    <?= t("gender") ?> <abbr title="required">*</abbr>
                </label>
                <select id="gender" name="gender" required style="margin-bottom: 0px">
                  <option <?= empty($data['gender']) ? 'selected' : '' ?> disabled value="">

                  </option>
                  <option value="M" <?= ($data['gender'] ?? '') === 'M' ? 'selected' : '' ?>><?= t("male") ?></option>
                  <option value="F" <?= ($data['gender'] ?? '') === 'F' ? 'selected' : '' ?>><?= t("female") ?></option>
                  <option value="O" <?= ($data['gender'] ?? '') === 'O' ? 'selected' : '' ?>><?= t("other") ?></option>
                </select>
                <?= isset($alert['gender']) ? '<span class="alert error">' . esc($alert['gender']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="nationality">
                  <?= t("nationality") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="nationality" name="nationality" value="<?= esc($data['nationality'] ?? '', 'attr') ?>" required>
                <?= isset($alert['nationality']) ? '<span class="alert error">' . esc($alert['nationality']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
            <h3> <?= t("address_section") ?>: </h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="street" style="min-width: fit-content">
                    <?= t("street") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="street" name="street" value="<?= esc($data['street'] ?? '', 'attr') ?>" required>
                <?= isset($alert['street']) ? '<span class="alert error">' . esc($alert['street']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="number">
                    <?= t("number") ?> <abbr title="required">*</abbr>
                </label>
                <input type="number" id="number" name="number" value="<?= esc($data['number'] ?? '', 'attr') ?>" required>
                <?= isset($alert['number']) ? '<span class="alert error">' . esc($alert['number']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="postcode" style="min-width: fit-content">
                    <?= t("postcode") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="postcode" name="postcode" value="<?= esc($data['postcode'] ?? '', 'attr') ?>" required>
                <?= isset($alert['postcode']) ? '<span class="alert error">' . esc($alert['postcode']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="city">
                    <?= t("city") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="city" name="city" value="<?= esc($data['city'] ?? '', 'attr') ?>" required>
                <?= isset($alert['city']) ? '<span class="alert error">' . esc($alert['city']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div></div>
              <div class="form-row">
                <label for="country">
                    <?= t("country") ?> <abbr title="required">*</abbr>
                </label>
                <input type="text" id="country" name="country" value="<?= esc($data['country'] ?? '', 'attr') ?>" required>
                <?= isset($alert['country']) ? '<span class="alert error">' . esc($alert['country']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
          <h3> <?= t("address_section") ?> 2: </h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="street2" style="min-width: fit-content">
                    <?= t("street") ?>
                </label>
                <input type="text" id="street2" name="street2" value="<?= esc($data['street2'] ?? '', 'attr') ?>">
                <?= isset($alert['street2']) ? '<span class="alert error">' . esc($alert['street2']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="number2">
                    <?= t("number") ?>
                </label>
                <input type="number" id="number2" name="number2" value="<?= esc($data['number2'] ?? '', 'attr') ?>">
                <?= isset($alert['number2']) ? '<span class="alert error">' . esc($alert['number2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="postcode2" style="min-width: fit-content">
                    <?= t("postcode") ?>
                </label>
                <input type="text" id="postcode2" name="postcode2" value="<?= esc($data['postcode2'] ?? '', 'attr') ?>">
                <?= isset($alert['postcode2']) ? '<span class="alert error">' . esc($alert['postcode2']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="city2">
                    <?= t("city") ?>
                </label>
                <input type="text" id="city2" name="city2" value="<?= esc($data['city2'] ?? '', 'attr') ?>">
                <?= isset($alert['city2']) ? '<span class="alert error">' . esc($alert['city2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div></div>
              <div class="form-row">
                <label for="country2">
                    <?= t("country") ?>
                </label>
                <input type="text" id="country2" name="country2" value="<?= esc($data['country2'] ?? '', 'attr') ?>">
                <?= isset($alert['country2']) ? '<span class="alert error">' . esc($alert['country2']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
          <h3> <?= t("email_section") ?>: </h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="email">
                    <?= t("email") ?> <abbr title="required">*</abbr>
                </label>
                <input type="email" id="email" name="email" value="<?= esc($data['email'] ?? '', 'attr') ?>" required>
                <?= isset($alert['email']) ? '<span class="alert error">' . esc($alert['email']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="email2">
                    <?= t("email") ?>
                </label>
                <input type="text" id="email2" name="email2" value="<?= esc($data['email2'] ?? '', 'attr') ?>">
                <?= isset($alert['email2']) ? '<span class="alert error">' . esc($alert['email2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <h3> <?= t("phone_section") ?>: </h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="phone-number">
                    <?= t("phone_number") ?> <abbr title="required">*</abbr>
                </label>
                <input type="tel" id="phone-number" name="phone-number" value="<?= esc($data['phone-number'] ?? '', 'attr') ?>" required>
                <?= isset($alert['phone-number']) ? '<span class="alert error">' . esc($alert['phone-number']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="phone-number2">
                  <?= t("phone_number") ?>
                </label>
                <input type="text" id="phone-number2" name="phone-number2" value="<?= esc($data['phone-number2'] ?? '', 'attr') ?>">
                <?= isset($alert['phone-number2']) ? '<span class="alert error">' . esc($alert['phone-number2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="phone-number3">
                  <?= t("phone_number") ?>
                </label>
                <input type="text" id="phone-number3" name="phone-number3" value="<?= esc($data['phone-number3'] ?? '', 'attr') ?>">
                <?= isset($alert['phone-number3']) ? '<span class="alert error">' . esc($alert['phone-number3']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
          <h3> <?= t("history_section") ?>: </h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="jbn-number">
                     <?= t("jbn_number") ?>
                </label>
                <input type="text" id="jbn-number" name="jbn-number" value="<?= esc($data['jbn-number'] ?? '', 'attr') ?>">
                <?= isset($alert['jbn-number']) ? '<span class="alert error">' . esc($alert['jbn-number']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="belt">
                  <?= t("belt") ?>
                </label>
                <input type="text" id="belt" name="belt" value="<?= esc($data['belt'] ?? '', 'attr') ?>">
                <?= isset($alert['belt']) ? '<span class="alert error">' . esc($alert['belt']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="judo-club">
                  <?= t("judo_club") ?>
                </label>
                <input type="text" id="judo-club" name="judo-club" value="<?= esc($data['judo-club'] ?? '', 'attr') ?>">
                <?= isset($alert['judo-club']) ? '<span class="alert error">' . esc($alert['judo-club']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>

        <article>
          <h3><?= t("medical_section") ?>:</h3>
            <fieldset class="grid">
              <div>
                <label for="medical-remarks">
                    <?= t("medical_remarks") ?>
                </label>
                <textarea id="medical-remarks" name="medical-remarks" value="<?= esc($data['medical-remarks'] ?? '', 'attr') ?>"></textarea>
                <?= isset($alert['medical-remarks']) ? '<span class="alert error">' . esc($alert['medical-remarks']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>

        <article>
          <h3><?= t("avg_section") ?>:</h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="avg-check">
                    <?= t("avg_check") ?> <abbr title="required">*</abbr>
                </label>
                <div>
                  <input type="checkbox" id="avg-check" name="avg-check" aria-invalid="false" value="1" <?= ($data['avg-check'] ?? '') === '1' ? 'checked' : '' ?> required />
                </div>
                <?= isset($alert['avg-check']) ? '<span class="alert error">' . esc($alert['avg-check']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <p><?= t("photo_check_desc") ?></p>
            <fieldset class="grid">
              <div class="form-row">
                <label for="photo-check">
                    <?= t("photo_check") ?>
                </label>
                <div>
                  <input type="checkbox" id="photo-check" name="photo-check" aria-invalid="false" value="1" <?= ($data['photo-check'] ?? '') === '1' ? 'checked' : '' ?> />
                </div>
                <?= isset($alert['photo-check']) ? '<span class="alert error">' . esc($alert['photo-check']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>

        <article>
          <fieldset class="grid">
            <div class="form-row">
              <label for="honesty-check">
                  <?= t("honesty_check") ?> <abbr title="required">*</abbr>
              </label>
              <div>
                <input type="checkbox" id="honesty-check" name="honesty-check" aria-invalid="false" value="1" <?= ($data['honesty-check'] ?? '') === '1' ? 'checked' : '' ?> required />
              </div>
              <?= isset($alert['honesty-check']) ? '<span class="alert error">' . esc($alert['honesty-check']) . '</span>' : '' ?>
            </div>
          </fieldset>
            <input type="submit" name="submit" value="Submit">
        </article>
        </form>
        <?php endif ?>
    </main>

<?php snippet('footer') ?>
