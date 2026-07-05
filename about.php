<?php
require "./order_functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>How It Works</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <h1>How It Works</h1>
  <p>An explanation of the session-based flow behind the Bistro Order Studio.</p>
  <nav class="site-nav">
    <a href="index.php">Order Form</a>
    <a href="process_order.php">Latest Receipt</a>
    <a href="about.php">How It Works</a>
  </nav>
</header>

<main>

  <section>
    <h2>Request flow</h2>
    <ol>
      <li><strong>index.php</strong> renders the order form. Each dropdown and radio button checks the current session value using <code>dessertSelected()</code>, <code>drinkSelected()</code>, and <code>drinkSizeSelected()</code>, so previously saved choices stay visibly selected.</li>
      <li>Submitting the form sends a POST request to <strong>process_order.php</strong>.</li>
      <li><strong>process_order.php</strong> calls <code>order()</code> from <code>order_functions.php</code>, which reads the POST values, applies the <code>(not selected)</code> fallback for anything missing, and saves each value into <code>$_SESSION</code>.</li>
      <li>The receipt page displays the saved order, along with live feedback (completion message, pairing suggestion, and price estimate) computed directly from the session.</li>
      <li>Clicking <strong>Order Again</strong> returns to index.php, which reads the same session values back out and repopulates the form automatically.</li>
      <li>Clicking <strong>Forget Order</strong> sends the browser to <strong>forget_order.php</strong>, which clears the session with <code>session_unset()</code> and <code>session_destroy()</code>, then redirects back to a blank form.</li>
    </ol>
  </section>

  <section>
    <h2>Why sessions instead of query strings or hidden inputs</h2>
    <p>Session variables persist on the server across multiple page loads without needing to pass data through the URL or repeat hidden fields on every page. This keeps the order data out of the browser history and address bar, avoids relying on the browser to carry state forward correctly, and lets any page in the app read the same saved values just by calling <code>sessionValue()</code>.</p>
  </section>

  <div class="form-actions">
    <a href="index.php">Back to Order Form</a>
  </div>

</main>

</body>
</html>
