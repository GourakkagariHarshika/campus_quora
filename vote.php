<?php
session_start();
include 'db.php';
$loggedInUserId = "RTPCS12345"; // Example

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $aid = $_POST['aid'] ?? '';
    $vote = $_POST['vote'] ?? '';

    if(!$aid || !in_array($vote, ['up','down'])){
        echo json_encode(['status'=>'error','message'=>'Invalid vote']);
        exit;
    }

    // Check existing vote
    $check = $conn->query("SELECT * FROM votes WHERE aid='$aid' AND user_id='$loggedInUserId'");
    if($check->num_rows > 0){
        $existing = $check->fetch_assoc();
        if($existing['vote_type'] === $vote){
            // Remove vote
            $conn->query("DELETE FROM votes WHERE aid='$aid' AND user_id='$loggedInUserId'");
            $userVote = '';
        } else {
            // Change vote
            $conn->query("UPDATE votes SET vote_type='$vote' WHERE aid='$aid' AND user_id='$loggedInUserId'");
            $userVote = $vote;
        }
    } else {
        // New vote
        $conn->query("INSERT INTO votes(aid, user_id, vote_type) VALUES('$aid','$loggedInUserId','$vote')");
        $userVote = $vote;
    }

    $vote_q = $conn->query("SELECT 
        SUM(vote_type='up') as upvotes, 
        SUM(vote_type='down') as downvotes 
        FROM votes WHERE aid='$aid'");
    $votes = $vote_q->fetch_assoc();

    echo json_encode([
        'status'=>'success',
        'up'=>$votes['upvotes'] ?? 0,
        'down'=>$votes['downvotes'] ?? 0,
        'userVote'=>$userVote
    ]);
}
?>

