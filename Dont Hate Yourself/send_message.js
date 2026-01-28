function sendMessage() {
  const input = document.getElementById("messageInput");

  fetch("api/send_message.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "content=" + encodeURIComponent(input.value)
  });

  input.value = "";
}
