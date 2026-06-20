<?php include 'header.php'; 
if(!isLoggedIn()) redirect('index.php');

$quiz_id = (int)$_GET['id'];
$quiz = $conn->query("SELECT * FROM quizzes WHERE id=$quiz_id AND is_published=1")->fetch_assoc();
if(!$quiz) die('Quiz not found');

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id=$quiz_id ORDER BY id");

if(isset($_POST['submit'])){
    $score = 0; $total = 0;
    $questions->data_seek(0);
    while($q = $questions->fetch_assoc()){
        $total += $q['marks'];
        $ans = $_POST['q'.$q['id']] ?? '';
        if($ans == $q['correct_option']) $score += $q['marks'];
    }
    $percentage = $total > 0 ? round($score / $total * 100) : 0;
    $conn->query("INSERT INTO attempts (user_id,quiz_id,score,total,percentage) VALUES ({$_SESSION['user']['id']},$quiz_id,$score,$total,$percentage)");
    $_SESSION['last_result'] = ['score'=>$score,'total'=>$total,'percentage'=>$percentage,'passed'=>$percentage>=$quiz['passing_score']];
    redirect("results.php?last=1");
}
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold"><?= htmlspecialchars($quiz['title']) ?></h1>
    <div class="text-right">
        <div class="text-2xl font-mono font-bold text-red-600" id="timer"></div>
        <div class="text-sm text-gray-600">Time Remaining</div>
    </div>
</div>

<form method="post" id="quizForm">
<?php $i=1; while($q = $questions->fetch_assoc()): ?>
    <div class="bg-white p-6 rounded-lg shadow mb-4">
        <p class="font-bold text-lg mb-4"><?= $i++ ?>. <?= htmlspecialchars($q['question_text']) ?> <span class="text-sm text-gray-600">[<?= $q['marks'] ?> mark]</span></p>
        <div class="space-y-2">
            <?php foreach(['a','b','c','d'] as $opt): if($q['option_'.$opt]): ?>
            <label class="block p-3 border rounded hover:bg-gray-50 cursor-pointer">
                <input type="radio" name="q<?= $q['id'] ?>" value="<?= $opt ?>" class="mr-2" required>
                <?= strtoupper($opt) ?>. <?= htmlspecialchars($q['option_'.$opt]) ?>
            </label>
            <?php endif; endforeach; ?>
        </div>
    </div>
<?php endwhile; ?>
<button type="submit" name="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg text-lg">Submit Quiz</button>
</form>

<script>
let timeLeft = <?= $quiz['time_limit'] * 60 ?>;
const timerEl = document.getElementById('timer');
const form = document.getElementById('quizForm');

function updateTimer() {
    if(timeLeft <= 0) {
        alert('Time up! Submitting quiz...');
        form.submit();
        return;
    }
    let min = Math.floor(timeLeft / 60);
    let sec = timeLeft % 60;
    timerEl.textContent = min + ':' + String(sec).padStart(2, '0');
    timeLeft--;
}
updateTimer();
setInterval(updateTimer, 1000);

// Warn before leaving
window.addEventListener('beforeunload', function(e) {
    e.preventDefault();
    e.returnValue = '';
});
</script>

<?php include 'footer.php'; ?>