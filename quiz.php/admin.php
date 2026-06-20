<?php include 'header.php'; 
if(!isAdmin()) redirect('index.php');

$msg = '';
if(isset($_POST['add_category'])){
    $name = $conn->real_escape_string($_POST['cat_name']);
    $conn->query("INSERT INTO categories (name) VALUES ('$name')");
    $msg = 'Category added!';
}

if(isset($_POST['create_quiz'])){
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $cat_id = (int)$_POST['category_id'];
    $time = (int)$_POST['time_limit'];
    $pass = (int)$_POST['passing_score'];
    
    $conn->query("INSERT INTO quizzes (title,description,category_id,time_limit,passing_score) VALUES ('$title','$desc',$cat_id,$time,$pass)");
    $quiz_id = $conn->insert_id;
    
    foreach($_POST['questions'] as $i => $qtext){
        if(!empty($qtext)){
            $qtext = $conn->real_escape_string($qtext);
            $a = $conn->real_escape_string($_POST['opt_a'][$i]);
            $b = $conn->real_escape_string($_POST['opt_b'][$i]);
            $c = $conn->real_escape_string($_POST['opt_c'][$i]);
            $d = $conn->real_escape_string($_POST['opt_d'][$i]);
            $correct = $conn->real_escape_string($_POST['correct'][$i]);
            $marks = (int)$_POST['marks'][$i];
            $conn->query("INSERT INTO questions (quiz_id,question_text,option_a,option_b,option_c,option_d,correct_option,marks) 
                         VALUES ($quiz_id,'$qtext','$a','$b','$c','$d','$correct',$marks)");
        }
    }
    $msg = 'Quiz created successfully!';
}

$categories = $conn->query("SELECT * FROM categories");
?>

<h1 class="text-3xl font-bold mb-6">Admin Panel</h1>
<?php if($msg): ?><div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= $msg ?></div><?php endif; ?>

<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Add Category</h2>
        <form method="post" class="flex gap-2">
            <input name="cat_name" placeholder="Category Name" class="flex-1 p-2 border rounded" required>
            <button name="add_category" class="bg-blue-600 text-white px-4 py-2 rounded">Add</button>
        </form>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Quick Stats</h2>
        <?php
        $stats = $conn->query("SELECT 
            (SELECT COUNT(*) FROM users WHERE role='student') as students,
            (SELECT COUNT(*) FROM quizzes) as quizzes,
            (SELECT COUNT(*) FROM attempts) as attempts")->fetch_assoc();
        ?>
        <p>Students: <b><?= $stats['students'] ?></b></p>
        <p>Quizzes: <b><?= $stats['quizzes'] ?></b></p>
        <p>Total Attempts: <b><?= $stats['attempts'] ?></b></p>
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow mt-6">
    <h2 class="text-xl font-bold mb-4">Create New Quiz</h2>
    <form method="post">
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <input name="title" placeholder="Quiz Title" class="p-2 border rounded" required>
            <select name="category_id" class="p-2 border rounded" required>
                <option value="">Select Category</option>
                <?php $categories->data_seek(0); while($c = $categories->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <input name="time_limit" type="number" placeholder="Time Limit (minutes)" class="p-2 border rounded" required>
            <input name="passing_score" type="number" placeholder="Passing Score %" value="40" class="p-2 border rounded" required>
        </div>
        <textarea name="description" placeholder="Description" class="w-full p-2 border rounded mb-4"></textarea>
        
        <h3 class="font-bold mb-2">Questions</h3>
        <div id="questions">
            <div class="border p-4 mb-3 rounded">
                <input name="questions[]" placeholder="Question text" class="w-full p-2 border rounded mb-2" required>
                <div class="grid grid-cols-2 gap-2 mb-2">
                    <input name="opt_a[]" placeholder="Option A" class="p-2 border rounded" required>
                    <input name="opt_b[]" placeholder="Option B" class="p-2 border rounded" required>
                    <input name="opt_c[]" placeholder="Option C" class="p-2 border rounded">
                    <input name="opt_d[]" placeholder="Option D" class="p-2 border rounded">
                </div>
                <div class="flex gap-2">
                    <select name="correct[]" class="p-2 border rounded" required>
                        <option value="">Correct Answer</option>
                        <option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option>
                    </select>
                    <input name="marks[]" type="number" value="1" placeholder="Marks" class="p-2 border rounded w-24">
                </div>
            </div>
        </div>
        <button type="button" onclick="addQuestion()" class="bg-gray-600 text-white px-4 py-2 rounded mb-4">+ Add Question</button>
        <br>
        <button name="create_quiz" class="bg-green-600 text-white px-6 py-3 rounded-lg">Create Quiz</button>
    </form>
</div>

<script>
function addQuestion(){
    const html = document.querySelector('#questions > div').outerHTML;
    document.getElementById('questions').insertAdjacentHTML('beforeend', html);
}
</script>

<?php include 'footer.php'; ?>