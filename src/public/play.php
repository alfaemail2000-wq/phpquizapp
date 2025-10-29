<?php
require __DIR__ . '/../app/session.php';
require_login();
$pdo = require __DIR__ . '/../app/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quiz_id'])) {
    // start attempt
    $quiz_id = (int)$_POST['quiz_id'];
    // compute total points
    $stmt = $pdo->prepare("SELECT SUM(points) FROM questions WHERE quiz_id = ?");
    $stmt->execute([$quiz_id]);
    $total_points = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare("INSERT INTO attempts (quiz_id, user_id, total_points) VALUES (?, ?, ?)");
    $stmt->execute([$quiz_id, $_SESSION['user_id'], $total_points]);
    $attempt_id = (int)$pdo->lastInsertId();
    redirect("/play.php?attempt=$attempt_id&q=1");
}

// show question q index for attempt
$attempt = null;
$attempt_id = (int)($_GET['attempt'] ?? 0);
$qIndex = (int)($_GET['q'] ?? 1);

$stmt = $pdo->prepare("SELECT * FROM attempts WHERE id = ? AND user_id = ?");
$stmt->execute([$attempt_id, $_SESSION['user_id']]);
$attempt = $stmt->fetch();
if (!$attempt) {
    flash_set('error','Ungültiger Versuch.');
    redirect('/quizzes.php');
}

// fetch question list
$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY id ASC");
$stmt->execute([$attempt['quiz_id']]);
$questions = $stmt->fetchAll();
$totalQuestions = count($questions);

if ($qIndex < 1) $qIndex = 1;
if ($qIndex > $totalQuestions) {
    // finish -> compute score
    // compute score from attempt_answers
    $stmt = $pdo->prepare("
      SELECT SUM(q.points) as score_sum
      FROM attempt_answers aa
      JOIN questions q ON q.id = aa.question_id
      WHERE aa.attempt_id = ? AND aa.is_correct = 1
    ");
    $stmt->execute([$attempt_id]);
    $score = (int)$stmt->fetchColumn();

    $finished_at = date('Y-m-d H:i:s');
    $duration = time() - strtotime($attempt['started_at']);
    $stmt = $pdo->prepare("UPDATE attempts SET finished_at = ?, score = ?, duration_seconds = ? WHERE id = ?");
    $stmt->execute([$finished_at, $score, $duration, $attempt_id]);

    redirect("/result.php?attempt=$attempt_id");
}

// current question
$question = $questions[$qIndex - 1];
$stmt = $pdo->prepare("SELECT * FROM options WHERE question_id = ?");
$stmt->execute([$question['id']]);
$options = $stmt->fetchAll();

// handle answer submit for this question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer_for_question'])) {
    $selected = isset($_POST['option']) ? (int)$_POST['option'] : null;
    // get correctness
    $is_correct = 0;
    if ($selected !== null) {
        $s = $pdo->prepare("SELECT is_correct FROM options WHERE id = ? AND question_id = ?");
        $s->execute([$selected, $question['id']]);
        $is_correct = (int)$s->fetchColumn();
    }

    // insert attempt_answers (allow update: if existing row replace)
    $ins = $pdo->prepare("
      INSERT INTO attempt_answers (attempt_id, question_id, selected_option_id, is_correct)
      VALUES (?, ?, ?, ?)
    ");
    $ins->execute([$attempt_id, $question['id'], $selected, $is_correct]);

    // next question
    redirect("/play.php?attempt=$attempt_id&q=" . ($qIndex + 1));
}

include __DIR__ . '/../templates/header.php';
?>
<h2>Frage <?= $qIndex ?> / <?= $totalQuestions ?></h2>
<p><?= e($question['text']) ?></p>

<form method="post">
    <?php foreach ($options as $opt): ?>
        <label>
            <input type="radio" name="option" value="<?= $opt['id'] ?>">
            <?= e($opt['text']) ?>
        </label><br>
    <?php endforeach; ?>

    <input type="hidden" name="answer_for_question" value="1">
    <button type="submit">Antwort bestätigen</button>
</form>

<?php include __DIR__ . '/../templates/footer.php'; ?>
