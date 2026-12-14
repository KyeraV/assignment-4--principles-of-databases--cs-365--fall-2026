<?php

require_once 'includes/helpers.php';

$connection = connectDB();
$results = null;

// Searches for matching entries
if (isset($_GET['search'])) {
    $results = searchEntries($connection, $_GET['search']);
}
?>

<!DOCTYPE html>
<htlm lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Password Manager</h1>
        <p>Manage all your login information in one place!</p>
    </header>

    <main>
        <section>
            <h2>Search your accounts</h2>

            <form method="GET">
                <input type="text" name="search" placeholder="Enter a search term..." required>

                <button type="submit">Search</button>
                
                <a href="index.php" class="clear-button">
                    Clear Results
                </a>
                
            </form>
        </section>

        <?php if ($results !== null): ?>
            <section>
                <h2>Search Results</h2>

                <table>
                    <tr>
                        <th>Website</th>
                        <th>URL</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Comment</th>
                        <th>Timestamp</th>
                    </tr>

                    <?php if ($results->num_rows > 0): ?>
                        <?php while ($row = $results->fetch_assoc()): ?>
                            <tr>
                                <?php foreach ($row as $value): ?>
                                    <td><?= htmlspecialchars($value ?? '') ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">No matching entries found.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>