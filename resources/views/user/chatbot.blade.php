<!DOCTYPE html>
<html>
<head>
    <title>Chatbot</title>
</head>
<body>

    <h2>Chatbot UPZ</h2>

    <form id="chatForm">
        @csrf

        <input type="text" id="message" placeholder="Tulis pesan...">
        <button type="submit">Kirim</button>
    </form>

    <div id="result"></div>

    <script>
    document.getElementById('chatForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        let message = document.getElementById('message').value;

        let response = await fetch('/chatbot', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                message: message
            })
        });

        let data = await response.json();

        document.getElementById('result').innerHTML =
            `<p>${data.reply}</p>`;
    });
    </script>

</body>
</html>