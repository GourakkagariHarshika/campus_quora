<?php
include "db.php";
session_start();

$user_id = $_SESSION['userid'] ?? 'Guest';
$qid = $_POST['qid'] ?? 0;
$answer_text = $_POST['answer'] ?? '';

if (!empty($answer_text) && $qid) {
    $stmt = $conn->prepare("INSERT INTO a (qid, user_id, answer_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $qid, $user_id, $answer_text);
    $stmt->execute();
    $aid = $stmt->insert_id;
    $stmt->close();
    echo json_encode(['status' => 'success', 'aid' => $aid]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Answer cannot be empty']);
}
?>

