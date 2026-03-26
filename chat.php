<?php
$dokter = $_GET['dokter'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#eef2f7;
}

.chat-container {
    max-width:600px;
    margin:auto;
    margin-top:30px;
}

.chat-box {
    height:400px;
    overflow-y:auto;
    background:white;
    padding:15px;
    border-radius:15px;
}

.msg {
    max-width:70%;
    padding:10px;
    border-radius:15px;
    margin-bottom:10px;
}

.user {
    background:#28a745;
    color:white;
    margin-left:auto;
    text-align:right;
}

.dokter {
    background:#e9ecef;
    color:black;
    margin-right:auto;
}

.input-box {
    display:flex;
    gap:10px;
    margin-top:10px;
}
</style>
</head>

<body>

<div class="chat-container">

<h5 class="mb-3">Chat dengan <?=$dokter?></h5>

<div id="chatBox" class="chat-box"></div>

<div class="input-box">
<input type="text" id="pesan" class="form-control" placeholder="Ketik pesan...">
<button onclick="kirimPesan()" class="btn btn-success">Kirim</button>
<a href="hapus_chat.php?dokter=<?=$dokter?>" class="btn btn-danger btn-sm mb-2">
Hapus Chat
</a>
</div>
</div>

<script>
function loadChat(){
    fetch('get_chat.php?dokter=<?=$dokter?>')
    .then(res => res.text())
    .then(data => {
        let chatBox = document.getElementById('chatBox');
        chatBox.innerHTML = data;
        chatBox.scrollTop = chatBox.scrollHeight; // auto scroll
    });
}

function kirimPesan(){
    let pesan = document.getElementById('pesan').value;

    if(pesan.trim() === '') return;

    fetch('send_chat.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'dokter=<?=$dokter?>&pesan='+encodeURIComponent(pesan)
    }).then(() => {
        document.getElementById('pesan').value = '';
        loadChat();
    });
}

/* ENTER = KIRIM */
document.getElementById('pesan').addEventListener("keypress", function(e){
    if(e.key === "Enter"){
        kirimPesan();
    }
});

/* AUTO REFRESH */
setInterval(loadChat, 1500);
loadChat();
</script>

</body>
</html>