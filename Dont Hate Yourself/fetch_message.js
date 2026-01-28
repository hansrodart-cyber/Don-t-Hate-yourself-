const chatBox = document.getElementById("chatBox");

function fetchMessages() {
  fetch("api/get_messages.php")
    .then(res => res.json())
    .then(data => {
      chatBox.innerHTML = "";
      data.forEach(msg => {
        const div = document.createElement("div");
        div.textContent = msg.content;
        chatBox.appendChild(div);
      });
    });
}

setInterval(fetchMessages, 3000);
fetchMessages();
