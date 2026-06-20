<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Quiz System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
<?php if(isLoggedIn()): ?>
<nav class="bg-blue-600 text-white p-4">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <a href="index.php" class="text-xl font-bold">Quiz System</a>
        <div class="space-x-4">
            <span>Hi, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
            <?php if(isAdmin()): ?>
                <a href="admin.php" class="hover:underline">Admin Panel</a>
            <?php endif; ?>
            <a href="results.php" class="hover:underline">My Results</a>
            <a href="logout.php" class="hover:underline">Logout</a>
        </div>
    </div>
</nav>
<?php endif; ?>
<div class="max-w-6xl mx-auto p-6">