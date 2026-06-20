<?php include 'header.php'; 
if(!isLoggedIn()) redirect('index.php');

if(isset($_GET['last']) && isset($_SESSION['last_result'])){
    $res = $_SESSION['last_result'];
    unset($_SESSION['last_result']);
    ?>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-8 rounded-lg shadow text-center">
            <h1 class="text-3xl font-bold mb-4">Quiz Completed!</h1>
            <div class="text-6xl font-bold mb-4 <?= $res['passed'] ? 'text-green-600' : 'text-red-600' ?>">
                <?= $res['percentage'] ?>%
            </div>
            <p class="text-xl mb-2">Your Score: <?= $res['score'] ?> / <?= $res['total'] ?></p>
            <p class="text-lg mb-6 <?= $res['passed'] ? 'text-green-600' : 'text-red-600' ?>">
                <?= $res['passed'] ? '✓ Passed!' : '✗ Failed' ?>
            </p>
            <a href="index.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg inline-block">Back to Dashboard</a>
        </div>
    </div>
    <?php
} else {
    $attempts = $conn->query("SELECT a.*, q.title, q.passing_score FROM attempts a 
                             JOIN quizzes q ON a.quiz_id=q.id 
                             WHERE a.user_id={$_SESSION['user']['id']} 
                             ORDER BY a.submitted_at DESC");
    ?>
    <h1 class="text-3xl font-bold mb-6">My Results</h1>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Quiz</th>
                    <th class="p-3 text-left">Score</th>
                    <th class="p-3 text-left">Percentage</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($a = $attempts->fetch_assoc()): 
                $passed = $a['percentage'] >= $a['passing_score']; ?>
                <tr class="border-t">
                    <td class="p-3"><?= htmlspecialchars($a['title']) ?></td>
                    <td class="p-3"><?= $a['score'] ?>/<?= $a['total'] ?></td>
                    <td class="p-3 font-bold"><?= $a['percentage'] ?>%</td>
                    <td class="p-3">
                        <span class="px-3 py-1 rounded text-sm <?= $passed ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $passed ? 'Passed' : 'Failed' ?>
                        </span>
                    </td>
                    <td class="p-3 text-sm"><?= date('d M Y, h:i A', strtotime($a['submitted_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
                <?php if($attempts->num_rows == 0): ?>
                <tr><td colspan="5" class="p-6 text-center text-gray-600">No attempts yet. Take a quiz!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php } ?>
<?php include 'footer.php'; ?>