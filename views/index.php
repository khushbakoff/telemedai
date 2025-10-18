<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>TeleMed.AI — Anonymous Consultation</title>

  <!-- Tailwind (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

  <!-- Brand CSS (glass, buttons, avatar, etc.) -->
  <link href="/public/css/style.css" rel="stylesheet" />

  <style>
    /* Small page-specific tweaks if style.css not loaded yet */
    .hero-btn { padding: .75rem 1.5rem; border-radius:.75rem; font-weight:600; }
  </style>
</head>
<body class="bg-gradient-to-br from-[#520c7d]/8 via-white to-[#6b5cf0]/8 min-h-screen font-sans">

  <div class="max-w-3xl mx-auto p-8 pt-16">
    <div class="glass-card p-8 rounded-2xl shadow-2xl border border-[#520c7d]/20">
      <div class="flex items-center gap-4">
        <div class="w-16 h-16 flex items-center justify-center rounded-full bg-gradient-to-br from-[#520c7d] to-[#6b5cf0] text-white text-2xl font-extrabold shadow-xl">
          🩺
        </div>
        <div>
          <h1 class="text-3xl md:text-4xl font-extrabold text-[#520c7d]">TeleMed.AI</h1>
          <p class="text-sm text-gray-500 mt-1">100% anonymous, AI-assisted medical consultations — private, safe, fast.</p>
        </div>
      </div>

      <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
        <div>
          <p class="text-gray-700 leading-relaxed">
            Seek medical advice without sharing your personal details. Our AI chatbot routes you to verified doctors based on symptoms, language and location — all while protecting your privacy.
          </p>

          <ul class="mt-4 space-y-2 text-sm text-gray-600">
            <li class="flex items-start gap-3"><span class="text-[#520c7d] font-bold">•</span> 100% anonymous sessions (no PII stored)</li>
            <li class="flex items-start gap-3"><span class="text-[#520c7d] font-bold">•</span> Encrypted chat, voice & file sharing</li>
            <li class="flex items-start gap-3"><span class="text-[#520c7d] font-bold">•</span> Auto-delete after 30 days</li>
          </ul>

          <form method="POST" action="/start" class="mt-6">
            <button class="hero-btn bg-gradient-to-r from-[#520c7d] to-[#6b5cf0] text-white hover:opacity-95 transition-shadow shadow-lg">
              Start Anonymous Consultation
            </button>
          </form>

          <p class="mt-4 text-xs text-gray-400">
            <strong>Note:</strong> No name, phone, email or IP is stored. You can export chat as an encrypted PDF during the 30-day retention period.
          </p>
        </div>

        <div>
          <div class="bg-white/85 border border-[#520c7d]/10 rounded-xl p-4 shadow-sm">
            <h3 class="text-lg font-semibold text-[#520c7d] mb-2">How it works</h3>
            <ol class="list-decimal pl-5 text-gray-700 space-y-2">
              <li><strong>Start</strong> an anonymous session.</li>
              <li><strong>Chat</strong> with AI about symptoms (language auto-detected).</li>
              <li><strong>Get matched</strong> to verified doctors and start a secure chat/call.</li>
            </ol>
          </div>

          <div class="mt-4 bg-white/80 border border-[#520c7d]/10 rounded-xl p-4 shadow-sm">
            <h4 class="text-sm font-medium text-gray-700">Why anonymity matters</h4>
            <p class="text-xs text-gray-600 mt-2">
              In conservative regions many avoid seeking care due to stigma or embarrassment. TeleMed.AI removes that barrier and helps people seek timely medical advice.
            </p>
          </div>
        </div>
      </div>

      <div class="mt-6 text-center text-xs text-gray-400">
        © <span id="year"></span> TeleMed.AI — Built for privacy-first healthcare
      </div>
    </div>
  </div>

  <script>
    // Insert current year
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
