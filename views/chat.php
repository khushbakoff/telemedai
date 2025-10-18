<?php
require_once __DIR__ . '/../includes/db.php';
$chat_id = intval($_GET['chat']);
$stmt = $pdo->prepare('SELECT * FROM chats WHERE id = ?');
$stmt->execute([$chat_id]);
$chat = $stmt->fetch();
if (!$chat) {
    http_response_code(404);
    echo 'Chat not found';
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>TeleMed.AI - Chat</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<link href="/public/css/style.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.4.1/flowbite.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.4.1/flowbite.min.js"></script>
</head>
<body class="bg-gradient-to-br from-[#520c7d]/10 via-white to-[#6b5cf0]/10 min-h-screen font-sans">

<div class="max-w-4xl mx-auto p-6 mt-10">
  <div class="glass-card p-6 rounded-2xl shadow-xl border border-[#520c7d]/20">
    <h2 class="text-3xl font-bold text-[#520c7d] mb-2 flex items-center gap-2">
      🩺 TeleMed.AI
    </h2>
    <p class="text-gray-500 text-sm mb-6">Anonymous health consultation powered by AI</p>

    <div id="messages" class="chat-box h-80 overflow-auto rounded-xl mb-4 p-4 space-y-2 bg-white/60 border border-[#520c7d]/10 shadow-inner"></div>

    <form id="msgForm" class="mt-3">
      <textarea id="content" class="w-full p-3 border border-[#520c7d]/30 rounded-xl focus:ring-2 focus:ring-[#520c7d]/30 outline-none shadow-sm placeholder-gray-400" placeholder="Type your message..."></textarea>
      <div class="flex flex-wrap gap-2 mt-3">
        <button id="sendBtn" type="submit" class="btn-primary">Send</button>
        <button id="suggestBtn" type="button" class="btn-secondary">Suggest Doctors</button>
        <a href="/api/chat/<?php echo $chat_id; ?>/export" class="btn-dark">Export (HTML)</a>
      </div>
    </form>

    <div id="doctors" class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6"></div>
  </div>
</div>

<script>
const chatId = <?php echo $chat_id;?>;

function append(msg, role){
  const box = document.getElementById('messages');
  const bubble = document.createElement('div');
  const base = 'px-3 py-2 rounded-lg max-w-[80%] shadow-sm';
  if(role==='patient'){
    bubble.className = base + ' bg-gradient-to-r from-[#520c7d] to-[#6b5cf0] text-white self-end ml-auto animate-fadeIn';
  } else {
    bubble.className = base + ' bg-white text-gray-800 border border-[#520c7d]/20 animate-fadeIn';
  }
  bubble.innerHTML = '<strong class="block text-xs opacity-70 mb-1">'+role+'</strong>'+msg;
  box.appendChild(bubble);
  box.scrollTop = box.scrollHeight;
}

document.getElementById('msgForm').addEventListener('submit', async (e)=>{
  e.preventDefault();
  const content=document.getElementById('content').value.trim();
  if(!content) return;
  append(content,'patient');
  const res=await fetch('/api/chat/'+chatId+'/message',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({content})});
  const j=await res.json();
  append(j.ai||'(no reply)','system');
  document.getElementById('content').value='';
});

document.getElementById('suggestBtn').addEventListener('click', async ()=>{
  const res = await fetch('/api/doctors/suggest');
  const j = await res.json();
  const list = document.getElementById('doctors');
  list.innerHTML = '';
  j.doctors.forEach(doc=>{
    const card = document.createElement('div');
    card.className = 'doctor-card';
    card.innerHTML = `
      <div class="flex items-center gap-3 mb-3">
        <div class="avatar">${doc.name.charAt(0)}</div>
        <div>
          <h3 class="font-semibold text-[#520c7d] text-lg">${doc.name}</h3>
          <p class="text-gray-500 text-sm">${doc.specialty}</p>
        </div>
      </div>
      <p class="text-green-700 font-semibold mt-1">$${doc.price} per consult</p>
      <button class="btn-primary w-full mt-3">Start Chat</button>
    `;
    card.querySelector('button').addEventListener('click', async ()=>{
      const formData = new FormData();
      formData.append('doctor', doc.name);
      const res = await fetch('/start', { method: 'POST', body: formData });
      window.location.href = res.url;
    });
    list.appendChild(card);
  });
});
</script>
</body>
</html>
