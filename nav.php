<nav>
    <div class="brand">
        <strong>Welcome <?= $_SESSION['username'] ?></strong>
    </div>
    <ul>
        <?php if($_SESSION['role'] == "customer"){ ?>
            <li><a class="nav-link" href="index.php">Game</a></li>
            <li><a class="nav-link" href="library.php">Library</a></li>
            <li><a class="nav-link" href="keranjang.php">Cart</a></li>
        <?php }; ?>

        <?php if($_SESSION['role'] == "admin"){ ?>
            <li><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li><a class="nav-link" href="index.php">Customer</a></li>
            <li><a class="nav-link" href="/../games.php">Game</a></li>
        <?php }; ?>
    
        <li><a class="nav-link" href="../auth/logout.php">Logout</a></li>
        
    </ul>
</nav>