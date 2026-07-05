<?php
require "./order_functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bistro Order Studio</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <h1>Bistro Order Studio</h1>
  <p>Build a dessert-and-drink order, submit it through PHP, and return later to see how session variables keep the form state intact.</p>
  <nav class="site-nav">
    <a href="index.php">Order Form</a>
    <a href="process_order.php">Latest Receipt</a>
    <a href="about.php">How It Works</a>
  </nav>
</header>

<main>

  <section class="insight-card">
    <h3>Live guidance</h3>
    <p><?= htmlspecialchars(completionMessage()); ?></p>
    <p class="insight-note"><?= htmlspecialchars(pairingSuggestion()); ?></p>
  </section>

  <section class="insight-card pricing-grid">
    <div>
      <h3>Estimated total</h3>
      <p class="price-figure"><?= htmlspecialchars(formattedTotal()); ?></p>
    </div>
    <div>
      <h3>Order profile</h3>
      <p><?= htmlspecialchars(orderProfile()); ?></p>
    </div>
  </section>

  <section class="order-form-card">
    <h2>Create your order</h2>
    <p>This page is the front end of the assignment. The form posts to PHP, and the submitted values are stored in session variables so the selection can be restored later.</p>

    <form action="process_order.php" method="post">
      <div class="form-row">
        <label for="dessert">Dessert</label>
        <select name="dessert" id="dessert">
          <option value="none">Select one...</option>
          <option value="Cheesecake" <?= dessertSelected("Cheesecake"); ?>>Cheesecake</option>
          <option value="Chocolate Cake" <?= dessertSelected("Chocolate Cake"); ?>>Chocolate Cake</option>
          <option value="Carrot Cake" <?= dessertSelected("Carrot Cake"); ?>>Carrot Cake</option>
          <option value="Tiramisu" <?= dessertSelected("Tiramisu"); ?>>Tiramisu</option>
        </select>
      </div>

      <div class="form-row">
        <label for="drink">Drink</label>
        <select name="drink" id="drink">
          <option value="none">Select one...</option>
          <option value="Coffee" <?= drinkSelected("Coffee"); ?>>Coffee</option>
          <option value="Hot Chocolate" <?= drinkSelected("Hot Chocolate"); ?>>Hot Chocolate</option>
          <option value="Root Beer" <?= drinkSelected("Root Beer"); ?>>Root Beer</option>
          <option value="Tea" <?= drinkSelected("Tea"); ?>>Tea</option>
          <option value="Milk" <?= drinkSelected("Milk"); ?>>Milk</option>
        </select>
      </div>

      <fieldset class="drink-size-group">
        <legend>Drink size</legend>
        <label><input type="radio" name="drinkSize" value="Small" <?= drinkSizeSelected("Small"); ?>> Small</label>
        <label><input type="radio" name="drinkSize" value="Medium" <?= drinkSizeSelected("Medium"); ?>> Medium</label>
        <label><input type="radio" name="drinkSize" value="Large" <?= drinkSizeSelected("Large"); ?>> Large</label>
      </fieldset>

      <div class="form-actions">
        <button type="submit">Submit Order</button>
        <a class="secondary-link" href="forget_order.php">Forget Saved Order</a>
      </div>
    </form>
  </section>

  <section class="checklist-card">
    <h3>Assignment checklist</h3>
    <ul>
      <li>Submit the form through PHP.</li>
      <li>Store dessert, drink, and drink size in session variables.</li>
      <li>Restore previous selections when the user orders again.</li>
      <li>Clear the session with the Forget Order page.</li>
    </ul>
  </section>

  <section class="snapshot-card">
    <h3>Saved session snapshot</h3>
    <p>Dessert: <?= htmlspecialchars(sessionValue('dessert')); ?></p>
    <p>Drink: <?= htmlspecialchars(sessionValue('drink')); ?></p>
    <p>Size: <?= htmlspecialchars(sessionValue('drinkSize')); ?></p>
  </section>

  <section class="progress-card">
    <h3>Order progress</h3>
    <p>Completed: <?= completedChoiceCount(); ?> of 3 choices</p>
    <p><?= htmlspecialchars(completionMessage()); ?></p>
  </section>

  <section class="price-summary-card">
    <h3>Price summary</h3>
    <p>Dessert estimate: $<?= number_format(dessertPrice(), 2); ?></p>
    <p>Drink estimate: $<?= number_format(drinkPrice(), 2); ?></p>
    <p>Total estimate: <?= htmlspecialchars(formattedTotal()); ?></p>
  </section>

</main>

</body>
</html>
