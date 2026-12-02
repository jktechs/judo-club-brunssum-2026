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
            <h3>Member:</h3>
            <div class="honeypot">
                <label for="website">Website <abbr title="required">*</abbr></label>
                <input type="url" id="website" name="website" tabindex="-1">
            </div>
            <fieldset class="grid">
              <div class="form-row">
                <label for="first-name" style="min-width: fit-content">
                    First name <abbr title="required">*</abbr>
                </label>
                <input type="text" id="first-name" name="first-name" placeholder="First name" value="<?= esc($data['first-name'] ?? '', 'attr') ?>" required>
                <?= isset($alert['first-name']) ? '<span class="alert error">' . esc($alert['first-name']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="initials">
                    Initials <abbr title="required">*</abbr>
                </label>
                <input type="text" id="initials" name="initials" placeholder="Initials" value="<?= esc($data['initials'] ?? '', 'attr') ?>" required>
                <?= isset($alert['initials']) ? '<span class="alert error">' . esc($alert['initials']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="last-name">
                    Last name <abbr title="required">*</abbr>
                </label>
                <input type="text" id="last-name" name="last-name" placeholder="Last name" value="<?= esc($data['last-name'] ?? '', 'attr') ?>" required>
                <?= isset($alert['last-name']) ? '<span class="alert error">' . esc($alert['last-name']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="birth-date">
                    Date of birth <abbr title="required">*</abbr>
                </label>
                <input type="date" id="birth-date" name="birth-date" placeholder="Date of birth" value="<?= esc($data['birth-date'] ?? '', 'attr') ?>" required>
                <?= isset($alert['birth-date']) ? '<span class="alert error">' . esc($alert['birth-date']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="gender">
                    Gender <abbr title="required">*</abbr>
                </label>
                <select id="gender" name="gender" required style="margin-bottom: 0px">
                  <option <?= empty($data['gender']) ? 'selected' : '' ?> disabled value="">
                    Select gender
                  </option>
                  <option value="M" <?= ($data['gender'] ?? '') === 'M' ? 'selected' : '' ?>>Male</option>
                  <option value="F" <?= ($data['gender'] ?? '') === 'F' ? 'selected' : '' ?>>Female</option>
                  <option value="O" <?= ($data['gender'] ?? '') === 'O' ? 'selected' : '' ?>>Other</option>
                </select>
                <?= isset($alert['gender']) ? '<span class="alert error">' . esc($alert['gender']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="nationality">
                  Nationality <abbr title="required">*</abbr>
                </label>
                <input type="text" id="nationality" name="nationality" placeholder="Nationality" value="<?= esc($data['nationality'] ?? '', 'attr') ?>" required>
                <?= isset($alert['nationality']) ? '<span class="alert error">' . esc($alert['nationality']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
            <h3>Address:</h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="street" style="min-width: fit-content">
                    Street <abbr title="required">*</abbr>
                </label>
                <input type="text" id="street" name="street" placeholder="Street" value="<?= esc($data['street'] ?? '', 'attr') ?>" required>
                <?= isset($alert['street']) ? '<span class="alert error">' . esc($alert['street']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="number">
                    Number <abbr title="required">*</abbr>
                </label>
                <input type="number" id="number" name="number" placeholder="Number" value="<?= esc($data['number'] ?? '', 'attr') ?>" required>
                <?= isset($alert['number']) ? '<span class="alert error">' . esc($alert['number']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="postcode" style="min-width: fit-content">
                    Postcode <abbr title="required">*</abbr>
                </label>
                <input type="text" id="postcode" name="postcode" placeholder="Postcode" value="<?= esc($data['postcode'] ?? '', 'attr') ?>" required>
                <?= isset($alert['postcode']) ? '<span class="alert error">' . esc($alert['postcode']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="city">
                    City <abbr title="required">*</abbr>
                </label>
                <input type="text" id="city" name="city" placeholder="City" value="<?= esc($data['city'] ?? '', 'attr') ?>" required>
                <?= isset($alert['city']) ? '<span class="alert error">' . esc($alert['city']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div></div>
              <div class="form-row">
                <label for="country">
                    Country <abbr title="required">*</abbr>
                </label>
                <input type="text" id="country" name="country" placeholder="Country" value="<?= esc($data['country'] ?? '', 'attr') ?>" required>
                <?= isset($alert['country']) ? '<span class="alert error">' . esc($alert['country']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
            <h3>Address 2:</h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="street2" style="min-width: fit-content">
                    Street
                </label>
                <input type="text" id="street2" name="street2" placeholder="Street" value="<?= esc($data['street2'] ?? '', 'attr') ?>">
                <?= isset($alert['street2']) ? '<span class="alert error">' . esc($alert['street2']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="number2">
                    Number
                </label>
                <input type="number" id="number2" name="number2" placeholder="Number" value="<?= esc($data['number2'] ?? '', 'attr') ?>">
                <?= isset($alert['number2']) ? '<span class="alert error">' . esc($alert['number2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="postcode2" style="min-width: fit-content">
                    Postcode
                </label>
                <input type="text" id="postcode2" name="postcode2" placeholder="Postcode" value="<?= esc($data['postcode2'] ?? '', 'attr') ?>">
                <?= isset($alert['postcode2']) ? '<span class="alert error">' . esc($alert['postcode2']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="city2">
                    City
                </label>
                <input type="text" id="city2" name="city2" placeholder="City" value="<?= esc($data['city2'] ?? '', 'attr') ?>">
                <?= isset($alert['city2']) ? '<span class="alert error">' . esc($alert['city2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div></div>
              <div class="form-row">
                <label for="country2">
                    Country
                </label>
                <input type="text" id="country2" name="country2" placeholder="Country" value="<?= esc($data['country2'] ?? '', 'attr') ?>">
                <?= isset($alert['country2']) ? '<span class="alert error">' . esc($alert['country2']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
            <h3>E-mail:</h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="email">
                    E-mail <abbr title="required">*</abbr>
                </label>
                <input type="email" id="email" name="email" placeholder="E-mail" value="<?= esc($data['email'] ?? '', 'attr') ?>" required>
                <?= isset($alert['email']) ? '<span class="alert error">' . esc($alert['email']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="email2">
                    E-mail
                </label>
                <input type="text" id="email2" name="email2" placeholder="E-mail" value="<?= esc($data['email2'] ?? '', 'attr') ?>">
                <?= isset($alert['email2']) ? '<span class="alert error">' . esc($alert['email2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <h3>Contact numbers:</h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="phone-number">
                    Phone number <abbr title="required">*</abbr>
                </label>
                <input type="tel" id="phone-number" name="phone-number" placeholder="Phone number" value="<?= esc($data['phone-number'] ?? '', 'attr') ?>" required>
                <?= isset($alert['phone-number']) ? '<span class="alert error">' . esc($alert['phone-number']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="phone-number2">
                    Phone number
                </label>
                <input type="text" id="phone-number2" name="phone-number2" placeholder="Phone number" value="<?= esc($data['phone-number2'] ?? '', 'attr') ?>">
                <?= isset($alert['phone-number2']) ? '<span class="alert error">' . esc($alert['phone-number2']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="phone-number3">
                    Phone number
                </label>
                <input type="text" id="phone-number3" name="phone-number3" placeholder="Phone number" value="<?= esc($data['phone-number3'] ?? '', 'attr') ?>">
                <?= isset($alert['phone-number3']) ? '<span class="alert error">' . esc($alert['phone-number3']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
            <h3>Previous JBN number (plus previous club):</h3>
            <fieldset class="grid">
              <div class="form-row">
                <label for="jbn-number">
                    JBN number
                </label>
                <input type="text" id="jbn-number" name="jbn-number" placeholder="JBN number" value="<?= esc($data['jbn-number'] ?? '', 'attr') ?>">
                <?= isset($alert['jbn-number']) ? '<span class="alert error">' . esc($alert['jbn-number']) . '</span>' : '' ?>
              </div>
              <div class="form-row">
                <label for="belt">
                    Belt
                </label>
                <input type="text" id="belt" name="belt" placeholder="Belt" value="<?= esc($data['belt'] ?? '', 'attr') ?>">
                <?= isset($alert['belt']) ? '<span class="alert error">' . esc($alert['belt']) . '</span>' : '' ?>
              </div>
            </fieldset>
            <fieldset class="grid">
              <div class="form-row">
                <label for="judo-club">
                    Judo club
                </label>
                <input type="text" id="judo-club" name="judo-club" placeholder="Judo club" value="<?= esc($data['judo-club'] ?? '', 'attr') ?>">
                <?= isset($alert['judo-club']) ? '<span class="alert error">' . esc($alert['judo-club']) . '</span>' : '' ?>
              </div>
            </fieldset>
        </article>
        <article>
            <input type="submit" name="submit" value="Submit">
        </article>
        </form>
        <?php endif ?>
    </main>

<?php snippet('footer') ?>
