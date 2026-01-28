
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventTicketSystem</title>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <link rel="stylesheet" href="../assets\css\style.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <div>
                <a href="index.php" class="logo">
                    <span class="logo-ticket">TICKET</span> 
                    <span class="logo-mitra">MITRA</span>
                </a>
            </div>

            <div class="nav-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="../public/add.php">Add Events</a>
                    <a href="../public/mytickets.php">My Tickets</a>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="../admin/dashboard.php">Admin</a>
                    <?php endif; ?>

                    <a href="../public/logout.php">Logout</a>
                <?php else: ?>
                    <a href="../public/login.php">Login</a>
                    <a href="../public/register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>