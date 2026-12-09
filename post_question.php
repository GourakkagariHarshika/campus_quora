<?php
include "db.php";
session_start();

$user_id = $_SESSION['userid'] ?? 'Guest';
$question_text = $_POST['question'] ?? '';
$tags = $_POST['tags'] ?? '';

if (!empty($question_text)) {
    $stmt = $conn->prepare("INSERT INTO q (user_id, question_text, tags) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user_id, $question_text, $tags);
    $stmt->execute();
    $qid = $stmt->insert_id;
    $stmt->close();
    echo json_encode(['status' => 'success', 'qid' => $qid]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Question cannot be empty']);
}
?>

