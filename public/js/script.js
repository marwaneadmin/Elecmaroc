// ================= PAGE SWITCHING =================
function switchPage(pageId) {
  // Hide all sections
  const pages = document.querySelectorAll(".page-section");
  pages.forEach((p) => p.classList.remove("active-page"));
  // Show the selected section
  const target = document.getElementById(pageId);
  if (target) target.classList.add("active-page");
  // Update active nav item
  const navItems = document.querySelectorAll(".nav-item");
  navItems.forEach((item) => item.classList.remove("active"));
  const navMap = {
    home: 0,
    infos: 1,
    ahzab: 2,
    results: 3,
    guide: 4,
    simulator: 5,
  };
  const index = navMap[pageId];
  if (index !== undefined && navItems[index]) {
    navItems[index].classList.add("active");
  }
}

function activateNav(index) {
  const navItems = document.querySelectorAll(".nav-item");
  if (navItems[index]) {
    navItems[index].classList.add("active");
  }
}

// ================= MAP SEARCH =================
function generateMapLink() {
  const city = document.getElementById("cityInput")?.value.trim();
  const region = document.getElementById("regionInput")?.value.trim();
  const resultDiv = document.getElementById("mapResult");
  if (!resultDiv) return;
  if (!city || !region) {
    resultDiv.innerHTML =
      '<span style="color:var(--morocco-red);">الرجاء إدخال المدينة والجهة للعثور على المكتب.</span>';
    return;
  }
  const query = encodeURIComponent(`bureau de vote ${city} ${region}`);
  const url = `https://www.google.com/maps/search/?api=1&query=${query}`;
  resultDiv.innerHTML = `<a href="${url}" target="_blank" style="color: var(--morocco-green); text-decoration: underline;">عرض موقع مكتب التصويت على الخريطة</a>`;
}

// ================= AI CHAT (Gemini) =================
function toggleChat() {
  const box = document.getElementById("ai-chatbox");
  if (!box) return;
  box.classList.toggle("ai-hidden");
}

document.addEventListener("DOMContentLoaded", () => {
  const sendBtn = document.getElementById("ai-send");
  const input = document.getElementById("ai-question");
  const messages = document.getElementById("ai-messages");
  const closeBtn = document.getElementById("close-ai");

  // Close chat on X
  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      const box = document.getElementById("ai-chatbox");
      if (box) box.classList.add("ai-hidden");
    });
  }

  // Unified send function for click and Enter key
  async function sendMessage() {
    if (!input || !messages) return;
    const text = input.value.trim();
    if (text === "") return;
    // Append user message
    messages.innerHTML += `<div class="msg-user">${text}</div>`;
    input.value = "";
    // Append placeholder for bot
    const botDiv = document.createElement("div");
    botDiv.className = "msg-bot";
    botDiv.innerText = "⏳ كنقلب على الجواب...";
    messages.appendChild(botDiv);
    messages.scrollTop = messages.scrollHeight;
    // Disable button during request
    if (sendBtn) sendBtn.disabled = true;
    try {
      // Use FormData to send question
      const formData = new FormData();
      formData.append("q", text);
      const res = await fetch("api/chatbot_gemini.php", {
        method: "POST",
        body: formData,
      });
      const data = await res.json();
      const answer =
        data.answer && data.answer !== ""
          ? data.answer
          : "سمح ليا، ما لقيتش جواب واضح.";
      botDiv.innerText = answer;
    } catch (err) {
      botDiv.innerText = "❌ وقع خطأ في الاتصال بالمساعد.";
    } finally {
      if (sendBtn) sendBtn.disabled = false;
      messages.scrollTop = messages.scrollHeight;
    }
  }
  // Click
  if (sendBtn) {
    sendBtn.addEventListener("click", sendMessage);
  }
  // Enter key
  if (input) {
    input.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        sendMessage();
      }
    });
  }
});
function startElectionTimer() {
  // 📅 Date des élections marocaines
  const electionDate = new Date("2026-09-08T00:00:00").getTime();

  setInterval(() => {
    const now = new Date().getTime();
    const distance = electionDate - now;

    if (distance <= 0) {
      document.getElementById("election-timer").innerHTML =
        "<strong>🗳️ يوم الاقتراع!</strong>";
      return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor(
      (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
    );
    const minutes = Math.floor(
      (distance % (1000 * 60 * 60)) / (1000 * 60)
    );
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById("days").innerText = days;
    document.getElementById("hours").innerText = hours;
    document.getElementById("minutes").innerText = minutes;
    document.getElementById("seconds").innerText = seconds;
  }, 1000);
}

// 🔥 Lancer le timer quand la page est prête
document.addEventListener("DOMContentLoaded", startElectionTimer);
