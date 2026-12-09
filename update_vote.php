<?php
session_start();
include 'db.php';

// ✅ Make sure we use the SAME session key as home.php
if (!isset($_SESSION['userid'])) {
    echo json_encode(['status' => 'error', 'message' => 'You must be logged in.']);
    exit();
}

$loggedInUserId = $_SESSION['userid'];

// ✅ Validate input
if (!isset($_POST['aid'], $_POST['type'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input.']);
    exit();
}

$aid = intval($_POST['aid']);
$type = $_POST['type'];

if (!in_array($type, ['up', 'down'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid vote type.']);
    exit();
}

// ✅ Check if user already voted
$stmt = $conn->prepare("SELECT vote_type FROM votes WHERE aid = ? AND user_id = ?");
$stmt->bind_param("is", $aid, $loggedInUserId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // --- Update existing vote ---
    $stmt = $conn->prepare("UPDATE votes SET vote_type = ? WHERE aid = ? AND user_id = ?");
    $stmt->bind_param("sis", $type, $aid, $loggedInUserId);
    $stmt->execute();
} else {
    // --- Insert new vote ---
    $stmt = $conn->prepare("INSERT INTO votes (aid, user_id, vote_type) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $aid, $loggedInUserId, $type);
    $stmt->execute();
}

// ✅ Get updated counts
$upRes = $conn->prepare("SELECT COUNT(*) AS c FROM votes WHERE aid = ? AND vote_type = 'up'");
$upRes->bind_param("i", $aid);
$upRes->execute();
$up = $upRes->get_result()->fetch_assoc()['c'];

$downRes = $conn->prepare("SELECT COUNT(*) AS c FROM votes WHERE aid = ? AND vote_type = 'down'");
$downRes->bind_param("i", $aid);
$downRes->execute();
$down = $downRes->get_result()->fetch_assoc()['c'];

// ✅ Return JSON
echo json_encode([
    'status' => 'success',
    'upvotes' => $up,
    'downvotes' => $down,
    'user_vote' => $type
]);
?>

