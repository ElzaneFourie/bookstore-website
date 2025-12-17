<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Turned Pages</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <script src="js/main.js"></script>
  <nav class="main-navbar">
    <div class="navbar-container">
      <div class="navbar-left">
        <button class="sidebar-toggle-btn" type="button" onclick="toggleSidebar()">📚</button>
        <a class="navbar-brand" href="index.php">Turned Pages</a>
      </div>
      <div class="search-container">
        <form class="search-form" method="GET" action="search_results.php">
          <input class="search-input" type="search" name="q" placeholder="Book Name, ISBN, Genre" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          <button class="search-btn" type="submit">🔍</button>
        </form>
      </div>
      <div class="user-actions">
        <?php if (is_logged_in()): ?>
          <a class="cart-link" href="cart.php">🛒</a>
          <div class="user-dropdown">
            <button class="user-btn" type="button" onclick="toggleUserMenu()">👤</button>
            <ul class="user-menu" id="userMenu">
              <li><a href="account.php">Account Info</a></li>
              <li><a href="wishlist.php">My Wishlist</a></li>
              <li><a href="my_listings.php">My Listings</a></li>
              <li><a href="order_history.php">Order History</a></li>
              <li><a href="list_book.php">List a Book</a></li>
              <?php if (is_admin()): ?>
                <li class="menu-divider"></li>
                <li><a href="admin.php">Admin Panel</a></li>
              <?php endif; ?>
              <li class="menu-divider"></li>
              <li><a href="logout.php">Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a class="login-btn" href="login.php">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <h5 class="sidebar-title">Turned Pages</h5>
      <button class="sidebar-close" type="button" onclick="toggleSidebar()">✕</button>
    </div>
    <div class="sidebar-body">
      <ul class="sidebar-nav">
        <li class="nav-item">
          <button class="nav-btn categories-btn" type="button" onclick="toggleCategories()">Categories <span>▼</span></button>
          <div class="categories-menu" id="categoriesMenu">
            <div class="category-links">
              <?php
                $categories = [
                  'Fiction','Science Fiction','Fantasy','Mystery','Romance',
                  'Thriller','Horror','Adventure','Biography','History',
                  'Educational','Children','Young Adult','Poetry','Drama',
                  'Comedy','Self-Help','Cookbook','Travel','Science',
                  'Philosophy','Religion','Art','Music','Sports','Health',
                  'Business','Technology','Other'
                ];
                foreach ($categories as $c):
              ?>
                <a class="category-link" href="search_results.php?q=<?= urlencode($c) ?>"><?= htmlspecialchars($c) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </li>
      </ul>

      <?php if (is_logged_in()): ?>
        <hr>
        <ul class="sidebar-nav">
          <li class="nav-item"><a class="nav-link" href="list_book.php">List A Book</a></li>
          <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
          <li class="nav-item"><a class="nav-link" href="account.php">Account Info</a></li>
          <li class="nav-item"><a class="nav-link" href="my_listings.php">My Book Listings</a></li>
          <li class="nav-item"><a class="nav-link" href="wishlist.php">My Wishlist</a></li>
          <li class="nav-item"><a class="nav-link" href="order_history.php">Order History</a></li>
        </ul>
      <?php endif; ?>

      <div class="sidebar-footer">
        <hr>
        <p><strong>Contact Us</strong></p>
        <p>Email: TurnedPages@example.com</p>
        <p>Phone: 012 345 6789</p>
      </div>
    </div>
  </div>
  <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>
