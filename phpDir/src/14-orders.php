<?php
require_once "auth/SupabaseAuth.php";
$auth = new SupabaseAuth();

include "functions.php";
include "includes/header.php";

$orders = [];
$error = null;

try {
    $orders = $auth->query('orders', [
        'select' => '*',
        'order'  => 'created_at.desc'
    ]);
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<section class="content">
  <aside class="col-xs-4">
      <?php Navigation(); ?>
  </aside>

  <article class="main-content col-xs-8">
      <h1>Orders</h1>
      <h2>Orders List</h2>

      <?php if ($auth->isLoggedIn()): ?>
          <p style="color: green;">
              Logged in as: <?php echo htmlspecialchars(($auth->getCurrentUser()['email'] ?? 'Guest')); ?>.
          </p>
      <?php else: ?>
          <p style="color: red;">
              You are not logged in - <a href="11-authentication.php">Login here</a>.
          </p>
      <?php endif; ?>

      <?php if ($error): ?>
          <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>

      <?php elseif (!empty($orders)): ?>
          <table style="width: 100%; border-collapse: collapse;">
              <thead>
                  <tr style="background-color: #F5F5F5;">
                      <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Customer</th>
                      <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Status</th>
                      <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Total Amount</th>
                      <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Notes</th>
                      <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Created At</th>
                  </tr>
              </thead>
              <tbody>
                  <?php foreach ($orders as $order): ?>
                      <tr>
                          <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($order['customer_name'] ?? ''); ?></td>
                          <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($order['status'] ?? ''); ?></td>
                          <td style="padding: 10px; border: 1px solid #ddd;"><?php echo number_format((float)($order['total_amount'] ?? 0), 2); ?></td>
                          <td style="padding: 10px; border: 1px solid #ddd;"><?php echo htmlspecialchars($order['notes'] ?? ''); ?></td>
                          <td style="padding: 10px; border: 1px solid #ddd;"><?php echo date('Y-m-d H:i:s', strtotime($order['created_at'] ?? '')); ?></td>
                      </tr>
                  <?php endforeach; ?>
              </tbody>
          </table>

      <?php else: ?>
          <p>No orders found.</p>
      <?php endif; ?>
  </article>
</section>

<?php
include "includes/footer.php";
?>