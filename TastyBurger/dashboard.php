<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Dashboard | Tasty Burger</title>
<link rel="stylesheet" href="style.css" />
<style>
  body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: url('images/background.jpg') center/cover no-repeat fixed;
    color: #fff;
  }

  .dashboard-container {
    display: flex;
    max-width: 1200px;
    margin: 80px auto 40px;
    background: rgba(0, 0, 0, 0.6);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.6);
  }

  .sidebar {
    width: 220px;
    background: rgba(0, 0, 0, 0.75);
    padding: 2rem 1rem;
    box-shadow: inset -4px 0 8px rgba(0,0,0,0.8);
  }

  .sidebar h2 {
    color: #ffca3a;
    margin-bottom: 2rem;
    text-align: center;
    font-weight: 700;
    font-size: 1.5rem;
  }

  .sidebar ul {
    list-style: none;
    padding: 0;
  }

  .sidebar ul li {
    margin-bottom: 1.3rem;
  }

  .sidebar ul li a {
    display: block;
    padding: 0.5rem 1rem;
    color: #fff;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s, color 0.3s;
  }

  .sidebar ul li a.active,
  .sidebar ul li a:hover {
    background: #ffca3a;
    color: #000;
  }

  .main-content {
    flex: 1;
    padding: 2rem;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 1.8rem;
    overflow-y: auto;
  }

  .food-card {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 1rem;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.6);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .food-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(255, 202, 58, 0.6);
  }

  .food-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 1rem;
  }

  .food-card h3 {
    margin-bottom: 0.5rem;
    color: #ffca3a;
    font-size: 1.25rem;
    text-align: center;
  }

  .food-card p {  
    font-size: 1rem;
    margin-bottom: 1rem;
    color: #ddd;
  }

  .food-card button {
    background-color: #ffca3a;
    color: #000;
    border: none;
    padding: 0.6rem 1.3rem;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .food-card button:hover {
    background-color: #ffd84d;
  }

  @media screen and (max-width: 900px) {
    .dashboard-container {
      flex-direction: column;
      margin: 60px 1rem 20px;
    }

    .sidebar {
      width: 100%;
      padding: 1rem 0.5rem;
      text-align: center;
    }

    .sidebar ul li {
      display: inline-block;
      margin-right: 1rem;
    }

    .sidebar ul li:last-child {
      margin-right: 0;
    }

    .main-content {
      padding: 1rem 0.5rem;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    }
  }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="dashboard-container">

  <nav class="sidebar">
    <h2>Hello, <?= htmlspecialchars($username) ?>!</h2>
    <ul>
      <li><a href="#" class="active" data-category="burgers">Burgers</a></li>
      <li><a href="#" data-category="pizza">Pizza</a></li>
      <li><a href="#" data-category="drinks">Drinks</a></li>
      <li><a href="#" data-category="desserts">Desserts</a></li>
      <li><a href="#" data-category="specials">Specials</a></li>
    </ul>
  </nav>

  <section class="main-content" id="menuItems">
    <?php
    // You may want to load this from database later
    $menuItems = [
      ['category' => 'burgers', 'name' => 'Classic Burger', 'price' => 120, 'img' => 'images/classic.jpg'],
      ['category' => 'burgers', 'name' => 'Cheese Burger', 'price' => 150, 'img' => 'images/cheese.jpg'],
      ['category' => 'pizza', 'name' => 'Pepperoni Pizza', 'price' => 250, 'img' => 'images/pepperoni.jpeg'],
      ['category' => 'pizza', 'name' => 'Hawaiian Pizza', 'price' => 250, 'img' => 'images/hawaiian.webp'],
      ['category' => 'drinks', 'name' => 'Matcha Milk Tea', 'price' => 80, 'img' => 'images/matcha.jpg'],
      ['category' => 'drinks', 'name' => 'Hokkaido Milk Tea', 'price' => 100, 'img' => 'images/hokkaido.jpg'],
      ['category' => 'desserts', 'name' => 'Ube Ice Cream', 'price' => 50, 'img' => 'images/ube.jpg'],
      ['category' => 'desserts', 'name' => 'Vanilla Ice Cream', 'price' => 60, 'img' => 'images/vanilla.jpg'],
      ['category' => 'specials', 'name' => 'Burger Combo', 'price' => 299, 'img' => 'images/combo1.jpg'],
      ['category' => 'specials', 'name' => 'Pizza Combo', 'price' => 499, 'img' => 'images/combo2.webp'],
    ];

    foreach ($menuItems as $item) :
    ?>
      <article class="food-card" data-category="<?= $item['category'] ?>">
        <img src="<?= $item['img'] ?>" alt="<?= htmlspecialchars($item['name']) ?>">
        <h3><?= htmlspecialchars($item['name']) ?></h3>
        <p>₱<?= number_format($item['price'], 2) ?></p>
        <button onclick="addToCart('<?= addslashes($item['name']) ?>', <?= $item['price'] ?>, '<?= addslashes($item['img']) ?>')">Add to Cart</button>
      </article>
    <?php endforeach; ?>
  </section>

</div>

<script>
  // Sidebar category filter
  const categoryLinks = document.querySelectorAll('.sidebar ul li a[data-category]');
  const foodCards = document.querySelectorAll('.food-card');

  function filterMenu(category) {
    foodCards.forEach(card => {
      card.style.display = card.dataset.category === category ? 'flex' : 'none';
    });
  }

  // Default filter to burgers
  filterMenu('burgers');

  categoryLinks.forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      categoryLinks.forEach(l => l.classList.remove('active'));
      link.classList.add('active');
      filterMenu(link.dataset.category);
    });
  });

  // Add to Cart function using fetch API
  function addToCart(name, price, image) {
    fetch('cart_handler.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'add', item: { name, price, image } })
    })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          alert(`${name} added to cart!`);
          // Optionally update cart count in navbar if you have an element with id='cart-count'
          const counter = document.getElementById('cart-count');
          if (counter) counter.textContent = data.totalItems;
        } else {
          alert('Failed to add item to cart.');
        }
      })
      .catch(() => alert('Network error. Try again.'));
  }
</script>

</body>
</html>
