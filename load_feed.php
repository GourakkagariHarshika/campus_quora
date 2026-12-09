<?php
include 'db.php';
header('Content-Type: application/json');

$questions = [];
$q_res = $conn->query("SELECT * FROM q ORDER BY qid DESC");

while($q = $q_res->fetch_assoc()){
    $qid = $q['qid'];
    $answers = [];
    $a_res = $conn->query("SELECT * FROM a WHERE qid='$qid' ORDER BY aid ASC");
    while($a = $a_res->fetch_assoc()){
        $answers[] = [
            'aid'=>$a['aid'],
            'user_id'=>$a['user_id'],
            'answer_text'=>$a['answer_text']
        ];
    }
    $q['answers'] = $answers;
    $questions[] = $q;
}

echo json_encode($questions);
?>

