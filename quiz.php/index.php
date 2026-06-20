<?php include 'header.php'; 

$error = '';
if(isset($_POST['login'])){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user;
            redirect('index.php');
        } else {
            $error = 'Invalid password';
        }
    } else {
        $error = 'User not found';
    }
}

if(isset($_POST['register'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $error = 'Email already exists';
    } else {
        $conn->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')");
        $error = 'Registered successfully! Please login.';
    }
}

if(!isLoggedIn()): ?>
<div class="max-w-md mx-auto mt-20">
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-center mb-6">Online Quiz System</h1>
        <?php if($error): ?><p class="bg-red-100 text-red-700 p-2 mb-4 rounded"><?= $error ?></p><?php endif; ?>
        
        <form method="post" id="loginForm">
            <h2 class="text-xl mb-4">Login</h2>
            <input name="email" type="email" placeholder="Email" class="w-full p-2 border rounded mb-3" required>
            <input name="password" type="password" placeholder="Password" class="w-full p-2 border rounded mb-3" required>
            <button name="login" class="w-full bg-blue-600 text-white p-2 rounded">Login</button>
        </form>
        
        <hr class="my-6">
        
        <form method="post">
            <h2 class="text-xl mb-4">Register as Student</h2>
            <input name="name" placeholder="Full Name" class="w-full p-2 border rounded mb-3" required>
            <input name="email" type="email" placeholder="Email" class="w-full p-2 border rounded mb-3" required>
            <input name="password" type="password" placeholder="Password" class="w-full p-2 border rounded mb-3" required>
            <button name="register" class="w-full bg-green-600 text-white p-2 rounded">Register</button>
        </form>
        
        <p class="text-sm text-gray-600 mt-4 text-center">Default Admin: admin@quiz.com / password</p>
    </div>
</div>
<?php else: 
$quizzes = $conn->query("SELECT q.*, c.name as category FROM quizzes q LEFT JOIN categories c ON q.category_id=c.id WHERE q.is_published=1 ORDER BY q.id DESC");
?>
<h1 class="text-3xl font-bold mb-6">Available Quizzes</h1>
<div class="grid md:grid-cols-3 gap-6">
    <?php while($quiz = $quizzes->fetch_assoc()): ?>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($quiz['title']) ?></h3>
        <p class="text-sm text-gray-600 mb-1">Category: <?= htmlspecialchars($quiz['category'] ?? 'General') ?></p>
        <p class="text-sm text-gray-600 mb-1">Time: <?= $quiz['time_limit'] ?> minutes</p>
        <p class="text-sm text-gray-600 mb-4">Pass: <?= $quiz['passing_score'] ?>%</p>
        <a href="quiz.php?id=<?= $quiz['id'] ?>" class="bg-blue-600 text-white px-4 py-2 rounded inline-block">Start Quiz</a>
    </div>
    <?php endwhile; ?>
    <?php if($quizzes->num_rows == 0): ?>
        <p class="col-span-3 text-gray-600">No quizzes available yet.</p>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>