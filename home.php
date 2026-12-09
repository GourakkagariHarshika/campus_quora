<?php
session_start(); // Start the session
include 'db.php'; // Database connection

// Remove the hardcoded user and use the actual logged-in user
if (!isset($_SESSION['userid'])) {
    // Redirect to login page if no user is logged in
    header("Location: login.php"); // change this to your login page
    exit();
}

$loggedInUserId = $_SESSION['userid']; // This will now reflect the logged-in user
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Quora - Home</title>
<style>
/* ---------------- STYLING ---------------- */

/* ---------------- STYLING ---------------- */
* {margin:0;padding:0;box-sizing:border-box;}
body {
  font-family: 'Segoe UI', Roboto, sans-serif;
  background: linear-gradient(135deg, #dfe9f3 0%, #ffffff 100%);
  color: #333;
  line-height:1.6;
  min-height:100vh;
}

/* NAVBAR */
.navbar {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 16px 0;
  position:sticky;
  top:0;
  z-index:1000;
  box-shadow:0 4px 20px rgba(0,0,0,0.1);
}
.navbar-content {
  max-width:1200px;
  margin:0 auto;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:0 24px;
}
.logo {
  font-size:1.6rem;
  font-weight:700;
  display:flex;
  align-items:center;
  gap:8px;
}
.links {
  display:flex;
  gap:32px;
}
.links a {
  color:white;
  text-decoration:none;
  padding:8px 16px;
  border-radius:20px;
  transition:all 0.3s ease;
  font-weight:500;
}
.links a:hover {
  background: rgba(255,255,255,0.2);
  transform:translateY(-1px);
}

/* LAYOUT */
.main-layout {
  max-width:1200px;
  margin:24px auto;
  display:grid;
  grid-template-columns:260px 1fr;
  gap:24px;
  padding:0 24px;
}

/* SIDEBAR */
.sidebar {
  background: linear-gradient(135deg, #f9f9fb, #e9ecff);
  border-radius:16px;
  padding:24px;
  box-shadow:0 8px 32px rgba(0,0,0,0.06);
  height:540px;
  position:sticky;
  top:100px;
  overflow-y:auto;
}
.sidebar h3 {
  font-size:1.2rem;
  font-weight:600;
  margin-bottom:20px;
  color:#2c3e50;
  display:flex;
  align-items:center;
  gap:8px;
}
.sidebar h3::before {content:"🏷️";}
.tags-container {display:flex;flex-direction:column;gap:8px;}
.sidebar .tag {
  cursor:pointer;
  padding:12px 16px;
  background:#f0f3ff;
  border-radius:12px;
  font-weight:500;
  transition:all 0.3s ease;
  border:1px solid transparent;
}
.sidebar .tag:hover {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color:white;
}

/* MAIN CONTAINER */
.container {
  display:flex;
  flex-direction:column;
  gap:24px;
}

/* BOXES */
.ask-box, .search-section, .question-card, .answer-box, .profile-section {
  border-radius:16px;
  padding:24px;
  background:white;
  box-shadow:0 8px 32px rgba(0,0,0,0.06);
  transition:all 0.3s ease;
}
.ask-box:hover, .question-card:hover, .profile-section:hover {
  transform: translateY(-3px);
  box-shadow:0 12px 40px rgba(0,0,0,0.1);
}

/* INPUTS */
textarea, input {
  width:100%;
  padding:16px;
  border:2px solid #e9ecef;
  border-radius:12px;
  font-size:14px;
  margin-bottom:12px;
  font-family:inherit;
  transition:all 0.3s ease;
}
textarea {min-height:100px;resize:none;}
textarea:focus,input:focus{
  border-color:#667eea;
  outline:none;
  box-shadow:0 0 0 3px rgba(102,126,234,0.1);
}

/* BUTTONS */
.btn {
  padding:12px 24px;
  border:none;
  border-radius:25px;
  cursor:pointer;
  font-weight:600;
  font-size:14px;
  transition:all 0.3s ease;
  text-transform:uppercase;
  letter-spacing:0.5px;
}
.btn-primary {
  background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
  color:white;
}
.btn-primary:hover {transform:translateY(-2px);}
.btn-secondary {
  background:linear-gradient(135deg,#f8f9fa 0%,#e9ecef 100%);
  color:#495057;
  border:2px solid #e9ecef;
}
.btn-secondary:hover {
  background:linear-gradient(135deg,#e9ecef 0%,#dee2e6 100%);
}
.btn-answer {
  background:linear-gradient(135deg,#ff6b6b 0%,#ee5a24 100%);
  color:white;
}

/* QUESTIONS */
.question-card{margin-bottom:20px;}
.tags{display:flex;gap:8px;margin:16px 0;}
.tag{background:#667eea;color:white;padding:6px 12px;border-radius:12px;font-size:12px;}
.answers{margin-top:16px;padding:16px;background:#f8f9fa;border-radius:12px;}
.vote-buttons{display:inline-flex;align-items:center;gap:6px;margin-left:10px;}
.vote-btn{cursor:pointer;background:none;border:none;font-size:16px;}
.vote-count{font-weight:bold;}
.vote-btn.active-up{color:green;}
.vote-btn.active-down{color:red;}

/* SCROLLBAR */
.sidebar::-webkit-scrollbar {width:6px;}
.sidebar::-webkit-scrollbar-thumb {
  background-color: rgba(102,126,234,0.5);
  border-radius: 3px;
}
.sidebar::-webkit-scrollbar-track {background: transparent;}

/* ---------------- PROFILE SECTION ---------------- */
.profile-section {
  background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
  border: 2px solid #fff;
  border-radius: 20px;
  color: #333;
  padding: 30px;
  animation: fadeIn 0.6s ease-in-out;
}
.profile-section h2 {
  font-size: 1.8rem;
  text-align: center;
  color: #4a148c;
  margin-bottom: 16px;
}
.profile-section p {
  font-size: 1.1rem;
  margin: 8px 0;
  background: rgba(255, 255, 255, 0.6);
  padding: 10px 16px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.profile-section button {
  display: block;
  margin: 20px auto 0;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  padding: 12px 30px;
  border-radius: 25px;
  font-weight: bold;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
}
.profile-section button:hover {
  transform: scale(1.05);
  box-shadow: 0 6px 18px rgba(0,0,0,0.2);
}

@keyframes fadeIn {
  from {opacity:0; transform:translateY(20px);}
  to {opacity:1; transform:translateY(0);}
}
/* ---------- COLORFUL QUESTION & ANSWER SECTION ---------- */

/* Each question card with subtle gradient background */
.question-card {
  background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
  border-left: 5px solid #667eea;
  transition: all 0.3s ease;
}
.question-card:hover {
  background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
  transform: scale(1.01);
}

/* Question text styling */
.question {
  font-size: 1.1rem;
  font-weight: 600;
  color: #2d3436;
  margin-bottom: 10px;
}

/* Tags with color variation */
.tag {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  padding: 6px 12px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 500;
  box-shadow: 0 3px 10px rgba(102,126,234,0.2);
}
.tag:nth-child(odd) {
  background: linear-gradient(135deg, #43cea2, #185a9d);
}
.tag:nth-child(even) {
  background: linear-gradient(135deg, #ff9966, #ff5e62);
}

/* Answers area with color cards */
.answers {
  margin-top: 16px;
  padding: 16px;
  border-radius: 16px;
  background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.answers p {
  background: white;
  padding: 10px 16px;
  border-radius: 10px;
  margin-bottom: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* Upvote / downvote buttons colorful hover */
.vote-btn:hover {
  transform: scale(1.2);
  transition: 0.2s ease;
}
.vote-btn.active-up {
  color: #16a34a;
  text-shadow: 0 0 5px #a7f3d0;
}
.vote-btn.active-down {
  color: #dc2626;
  text-shadow: 0 0 5px #fecaca;
}
/* --- PROFILE SECTION ENHANCEMENT --- */
.hidden {
  display: none;
}

/* Smooth fade-in effect */
.show-profile {
  animation: fadeInProfile 0.7s ease-in-out forwards;
}

@keyframes fadeInProfile {
  0% {
    opacity: 0;
    transform: scale(0.9);
    filter: brightness(0.8);
  }
  100% {
    opacity: 1;
    transform: scale(1);
    filter: brightness(1);
  }
}

/* Add a subtle glowing border when visible */
.profile-section.show-profile {
  box-shadow: 0 0 20px rgba(118, 75, 162, 0.4), 0 0 40px rgba(102, 126, 234, 0.2);
  border: 3px solid rgba(118, 75, 162, 0.3);
  background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
}


</style>
</head>
<body>

<header class="navbar">
  <div class="navbar-content">
    <div class="logo">🎓 Campus Quora</div>
    <nav class="links">
      <a href="#">Home</a>
      
      <a href="#" onclick="showProfile()">Profile</a>
      <section class="profile-section hidden" id="profileSection">
  <h2>👤 Profile</h2>
  <p><strong>User ID:</strong> <span id="profileUserId"><?php echo htmlspecialchars($loggedInUserId); ?></span></p>
  <?php
  // Optional: Count questions and answers posted by user
  $qCount = $conn->query("SELECT COUNT(*) AS c FROM q WHERE user_id='$loggedInUserId'")->fetch_assoc()['c'];
  $aCount = $conn->query("SELECT COUNT(*) AS c FROM a WHERE user_id='$loggedInUserId'")->fetch_assoc()['c'];
  ?>
  <p><strong>Questions Posted:</strong> <?php echo $qCount; ?></p>
  <p><strong>Answers Posted:</strong> <?php echo $aCount; ?></p>
  <button class="btn btn-secondary" onclick="closeProfile()">Close Profile</button>
</section>

      <a href="mini_welcome.html">Logout</a>
    </nav>
  </div>
</header>

<div class="main-layout">
 <aside class="sidebar">
  <h3>Popular Tags</h3>
  <div class="tags-container">
    <span class="tag" onclick="filterByTag('AI')">🤖 AI</span>
    <span class="tag" onclick="filterByTag('CSE')">💻 CSE</span>
    <span class="tag" onclick="filterByTag('Placements')">🎯 Placements</span>
    <span class="tag" onclick="filterByTag('Communication Skills')">🗣️ Communication Skills</span>
    <span class="tag" onclick="filterByTag('Aptitude')">🧠 Aptitude</span>
    <span class="tag" onclick="filterByTag('Reasoning')">🧐 Reasoning</span>
    <span class="tag" onclick="filterByTag('Interview')">💼 Interview</span>
    <span class="tag" onclick="filterByTag('Programming')">👨‍💻 Programming</span>
    <span class="tag" onclick="filterByTag('Leadership')">🏅 Leadership</span>
    <span class="tag" onclick="filterByTag('Time Management')">⏱️ Time Management</span>
  </div>
</aside>


  <main class="container">
    <section class="ask-box">
      <h3>💡 Ask a Question</h3>
      <textarea id="askInput" placeholder="What would you like to know?"></textarea>
      <input type="text" id="tagInput" placeholder="Add relevant tags (e.g., AI, CSE)">
      <button class="btn btn-primary" onclick="postQuestion()">Post Question</button>
    </section>

    <section class="search-section">
      <div class="search-box">
        <input type="text" id="searchInput" placeholder="🔍 Search questions, topics, or tags...">
        <button class="btn btn-secondary" onclick="searchQuery()">Search</button>
      </div>
    </section>

    <section class="feed" id="feed">
      <h2>📋 Recent Questions</h2>

      <?php
      // Load all questions and answers
      $q_res = $conn->query("SELECT * FROM q ORDER BY qid DESC");
      while($q = $q_res->fetch_assoc()){
          $qid = $q['qid'];
          $tags = $q['tags'] ? explode(',', $q['tags']) : [];
          echo '<div class="question-card" data-question-id="'.$qid.'">';
          echo '<p class="question">'.$q['question_text'].'</p>';
          echo '<div class="tags">'.implode(' ', array_map(fn($t)=>"<span class='tag'>$t</span>", $tags)).'</div>';
          echo '<button class="btn btn-answer" onclick="showAnswerBox(this)">Answer Question</button>';
          echo '<div class="answer-box hidden">';
          echo '<textarea placeholder="Write your answer..."></textarea>';
          echo '<button class="btn btn-primary" onclick="submitAnswer(this)">Submit Answer</button>';
          echo '</div>';

          // Fetch answers
          $a_res = $conn->query("SELECT * FROM a WHERE qid='$qid' ORDER BY aid ASC");
          echo '<div class="answers">';
          while($a = $a_res->fetch_assoc()){
              $aid = $a['aid'];

              // Get upvote/downvote counts dynamically from votes table
              $upRes = $conn->prepare("SELECT COUNT(*) AS c FROM votes WHERE aid=? AND vote_type='up'");
              $upRes->bind_param("i",$aid); $upRes->execute();
              $up = $upRes->get_result()->fetch_assoc()['c'];

              $downRes = $conn->prepare("SELECT COUNT(*) AS c FROM votes WHERE aid=? AND vote_type='down'");
              $downRes->bind_param("i",$aid); $downRes->execute();
              $down = $downRes->get_result()->fetch_assoc()['c'];

              // Check if logged-in user voted
              $userVoteRes = $conn->prepare("SELECT vote_type FROM votes WHERE aid=? AND user_id=?");
              $userVoteRes->bind_param("is",$aid,$loggedInUserId); $userVoteRes->execute();
              $userVoteRow = $userVoteRes->get_result()->fetch_assoc();
              $userVote = $userVoteRow['vote_type'] ?? null;

              echo '<p><strong>'.$a['user_id'].':</strong> '.$a['answer_text'];
              echo ' <span class="vote-buttons">';
              echo '<button class="vote-btn '.($userVote==='up'?'active-up':'').'" onclick="vote('.$aid.',\'up\')">👍</button>';
              echo '<span class="vote-count" id="up-'.$aid.'">'.$up.'</span>';
              echo '<button class="vote-btn '.($userVote==='down'?'active-down':'').'" onclick="vote('.$aid.',\'down\')">👎</button>';
              echo '<span class="vote-count" id="down-'.$aid.'">'.$down.'</span>';
              echo '</span></p>';
          }
          echo '</div>';
          echo '</div>';
      }
      ?>
    </section>
  </main>
</div>

<script>
function showAnswerBox(btn){
  const box = btn.nextElementSibling;
  box.classList.toggle("hidden");
  if(!box.classList.contains("hidden")){
    box.querySelector("textarea").focus();
  }
}

function postQuestion(){
  const text = document.getElementById("askInput").value.trim();
  const tags = document.getElementById("tagInput").value.trim();
  if(!text) return alert("Please write a question.");

  fetch('post_question.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`question=${encodeURIComponent(text)}&tags=${encodeURIComponent(tags)}`
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.status==='success'){ location.reload(); }
    else alert(data.message);
  });
}

function submitAnswer(btn){
  const text = btn.previousElementSibling.value.trim();
  const qid = btn.closest('.question-card').dataset.questionId;
  if(!text) return alert("Please write an answer.");

  fetch('post_answer.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`qid=${qid}&answer=${encodeURIComponent(text)}`
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.status==='success'){ location.reload(); }
    else alert(data.message);
  });
}

function filterByTag(tag){
  document.querySelectorAll(".question-card").forEach(card=>{
    const tags = [...card.querySelectorAll('.tag')].map(t=>t.innerText.toLowerCase());
    card.style.display = tags.includes(tag.toLowerCase()) ? 'block' : 'none';
  });
}

function searchQuery(){
  const query = document.getElementById("searchInput").value.toLowerCase().trim();
  document.querySelectorAll(".question-card").forEach(card=>{
    const qText = card.querySelector('.question').innerText.toLowerCase();
    const tags = [...card.querySelectorAll('.tag')].map(t=>t.innerText.toLowerCase());
    card.style.display = (qText.includes(query) || tags.some(t=>t.includes(query))) ? 'block' : 'none';
  });
}

function vote(aid, type) {
  fetch('update_vote.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `aid=${aid}&type=${type}`
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      document.getElementById('up-' + aid).innerText = data.upvotes;
      document.getElementById('down-' + aid).innerText = data.downvotes;

      // Fix: Properly highlight active vote buttons
      const answerDiv = document.getElementById('up-' + aid).closest('p');
      const upBtn = answerDiv.querySelector('button:nth-of-type(1)');
      const downBtn = answerDiv.querySelector('button:nth-of-type(2)');

      upBtn.classList.toggle('active-up', data.user_vote === 'up');
      downBtn.classList.toggle('active-down', data.user_vote === 'down');
    } else {
      alert(data.message);
    }
  })
  .catch(err => alert("Error: " + err));
}

function showAnswerBox(btn){
  const box = btn.nextElementSibling;
  box.classList.toggle("hidden");
  if(!box.classList.contains("hidden")){
    box.querySelector("textarea").focus();
  }
}

// --- BAD WORDS ARRAY ---
const badWords = ["idiot", "rascal", "stupid", "dumb", "fool", "nonsense", "jerk", "moron", "loser","crazy",
    "nasty", "trash", "rude", "lazy", "dumbhead", "weirdo", "pig", "donkey", "clown", "useless",
    "silly", "lame", "ugly", "pathetic", "dork", "mean", "freak", "coward", "liar", "psycho",
    "nerd", "goof", "dope", "sucker", "noob", "slow", "lazybones", "joker", "dimwit", "stinker",
    "nut", "baboon", "blockhead", "twit", "airhead", "meanie", "snob", "lowlife", "wannabe", "boring",
    "cranky", "toxic", "irritating", "useless", "numbskull", "lout", "punk", "cheater", "fake", "bully",
    "crybaby", "cow", "dog", "monkey", "goat", "worm", "snake", "bug", "rat", "troll",
    "weasel", "bozo", "clueless", "bimbo", "dim", "weakling", "lamebrain", "blocker","trashbrain","dirtbag",
    "ignorant", "meanhead", "slowpoke", "snail", "nag", "moaner", "whiner", "messy", "grumpy", "annoying",
    "loudmouth", "snitch", "faker", "weird", "badguy","lover", "rough", "crook", "immature", "wild", "dumbbell"]; // Add all bad words here
const badWordsRegex = new RegExp(`\\b(${badWords.join("|")})\\b`, "i");

function postQuestion(){
  const text = document.getElementById("askInput").value.trim();
  const tags = document.getElementById("tagInput").value.trim();
  if(!text) return alert("Please write a question.");

  // --- BAD WORD CHECK ---
  if(badWordsRegex.test(text)){
    alert("Bad content is not supported on this platform. The issue will be reported to the Chief Warden's office.");
    return; // prevent submission
  }

  fetch('post_question.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`question=${encodeURIComponent(text)}&tags=${encodeURIComponent(tags)}`
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.status==='success'){ location.reload(); }
    else alert(data.message);
  });
}

function submitAnswer(btn){
  const text = btn.previousElementSibling.value.trim();
  const qid = btn.closest('.question-card').dataset.questionId;
  if(!text) return alert("Please write an answer.");

  // --- BAD WORD CHECK ---
  if(badWordsRegex.test(text)){
    alert("Bad content is not supported on this platform. The issue will be reported to the Chief Warden's office.");
    return; // prevent submission
  }

  fetch('post_answer.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`qid=${qid}&answer=${encodeURIComponent(text)}`
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.status==='success'){ location.reload(); }
    else alert(data.message);
  });
}

function filterByTag(tag){
  document.querySelectorAll(".question-card").forEach(card=>{
    const tags = [...card.querySelectorAll('.tag')].map(t=>t.innerText.toLowerCase());
    card.style.display = tags.includes(tag.toLowerCase()) ? 'block' : 'none';
  });
}

function searchQuery(){
  const query = document.getElementById("searchInput").value.toLowerCase().trim();
  document.querySelectorAll(".question-card").forEach(card=>{
    const qText = card.querySelector('.question').innerText.toLowerCase();
    const tags = [...card.querySelectorAll('.tag')].map(t=>t.innerText.toLowerCase());
    card.style.display = (qText.includes(query) || tags.some(t=>t.includes(query))) ? 'block' : 'none';
  });
}

function vote(aid, type){
  fetch('update_vote.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`aid=${aid}&type=${type}`
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.status==='success'){
      document.getElementById('up-'+aid).innerText = data.upvotes;
      document.getElementById('down-'+aid).innerText = data.downvotes;

      // Highlight logged-in user's vote
      const upBtn = document.getElementById('up-'+aid).previousElementSibling;
      const downBtn = document.getElementById('down-'+aid).nextElementSibling;
      upBtn.classList.toggle('active-up', data.user_vote==='up');
      downBtn.classList.toggle('active-down', data.user_vote==='down');
    } else alert(data.message);
  });
}
function showProfile() {
  // Hide main sections
  document.querySelectorAll('.ask-box, .search-section, .feed, .sidebar').forEach(el => {
    el.style.display = 'none';
  });

  // Show profile section with colorful animation
  const profile = document.getElementById('profileSection');
  profile.classList.remove('hidden');
  profile.classList.add('show-profile');
}

function closeProfile() {
  const profile = document.getElementById('profileSection');

  // Fade-out effect before hiding
  profile.classList.remove('show-profile');
  setTimeout(() => {
    profile.classList.add('hidden');
  }, 400);

  // Restore main content
  document.querySelectorAll('.ask-box, .search-section, .feed, .sidebar').forEach(el => {
    el.style.display = 'block';
  });
}


</script>

</body>
</html>

