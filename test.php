<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WriteNow Agency Chatbot</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        #chatbot-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 350px;
            height: 500px;
            background-color: #f0f0f0;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        #chatbot-header {
            background-color: #4a90e2;
            color: white;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #chatbot-header img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 10px;
        }

        #close-chat {
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        #chat-messages {
            flex-grow: 1;
            overflow-y: auto;
            padding: 10px;
        }

        .user, .bot {
            margin-bottom: 10px;
            padding: 8px 12px;
            border-radius: 18px;
            max-width: 80%;
        }

        .user {
            background-color: #4a90e2;
            color: white;
            align-self: flex-end;
            margin-left: auto;
        }

        .bot {
            background-color: #e9e9e9;
            color: #333;
            align-self: flex-start;
        }

        #service-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 10px;
            background-color: #f9f9f9;
        }

        #service-buttons button {
            margin: 5px;
            padding: 8px 12px;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #service-buttons button:hover {
            background-color: #3a7bc8;
        }

        #user-input {
            display: flex;
            padding: 10px;
            background-color: white;
        }

        #user-message {
            flex-grow: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 20px;
            margin-right: 10px;
        }

        #send-message {
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #send-message:hover {
            background-color: #3a7bc8;
        }

        #chat-icon {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #4a90e2;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .whatsapp-button {
            background-color: #25D366;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .whatsapp-button:hover {
            background-color: #128C7E;
        }
    </style>
</head>
<body>
    <div id="chatbot-container">
        <div id="chatbot-header">
            <img src="/images/dalee.webp" alt="WriteNow Logo">
            <span>WriteNow Assistant</span>
            <button id="close-chat"><i class="fas fa-times"></i></button>
        </div>
        <div id="chat-messages"></div>
        <div id="service-buttons"></div>
        <div id="user-input">
            <input type="text" id="user-message" placeholder="Type your message...">
            <button id="send-message"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
    <div id="chat-icon">
        <i class="fas fa-comments"></i>
    </div>

    <script>
        // Chatbot state
        let chatHistory = [];
        let selectedService = null;

        // DOM Elements
        const chatIcon = document.getElementById('chat-icon');
        const chatbotContainer = document.getElementById('chatbot-container');
        const closeChat = document.getElementById('close-chat');
        const chatMessages = document.getElementById('chat-messages');
        const userInput = document.getElementById('user-message');
        const sendMessage = document.getElementById('send-message');
        const serviceButtons = document.getElementById('service-buttons');

        // Event Listeners
        chatIcon.addEventListener('click', openChat);
        closeChat.addEventListener('click', closeChatt);
        sendMessage.addEventListener('click', sendUserMessage);
        userInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendUserMessage();
        });

        function openChat() {
            chatbotContainer.style.display = 'flex';
            chatIcon.style.display = 'none';
            if (chatHistory.length === 0) {
                addBotMessage("Hello! I'm Alex, your virtual assistant for WriteNow Agency. How can I help you today? You can ask about our services or click one of the buttons below to learn more.");
                displayServiceButtons();
            }
        }

        function closeChatt() {
            chatbotContainer.style.display = 'none';
            chatIcon.style.display = 'flex';
        }

        function displayServiceButtons() {
            const services = [
                'Business Strategy & Growth',
                'Branding & Marketing',
                'Web Development',
                'Content & SEO',
                'Revenue Acceleration',
                'SaaS & AI Solutions',
                'Career Services',
                'Graphic Design',
                'Printing Services'
            ];
            serviceButtons.innerHTML = '';
            services.forEach(service => {
                const button = document.createElement('button');
                button.textContent = service;
                button.addEventListener('click', () => selectService(service));
                serviceButtons.appendChild(button);
            });
        }

        function selectService(service) {
            selectedService = service;
            addUserMessage(`I'm interested in ${service}`);
            fetchOpenAIResponse(`Tell me more about the ${service} service`);
        }

        function sendUserMessage() {
            const message = userInput.value.trim();
            if (message) {
                addUserMessage(message);
                userInput.value = '';
                fetchOpenAIResponse(message);
            }
        }

        function addUserMessage(message) {
            addMessageToChat('user', message);
            chatHistory.push({ role: 'user', content: message });
        }

        function addBotMessage(message) {
            addMessageToChat('bot', message);
            chatHistory.push({ role: 'assistant', content: message });
        }

        function addMessageToChat(sender, message) {
            const messageElement = document.createElement('div');
            messageElement.classList.add(sender);
            messageElement.textContent = message;
            chatMessages.appendChild(messageElement);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        async function fetchOpenAIResponse(message) {
            const API_KEY = 'YOUR_API_KEY_HERE'; // Replace with your actual OpenAI API key
            const API_URL = 'https://api.openai.com/v1/chat/completions';

            const instructions = `
                You are Alex, a virtual assistant for WriteNow Agency. Provide brief, engaging responses about our services:
                1. Business Strategy & Growth: ZAR 10,000 - ZAR 30,000+
                2. Branding & Marketing: ZAR 8,000 - ZAR 20,000+
                3. Web Development: ZAR 8,000 - ZAR 40,000+
                4. Content & SEO: ZAR 3,000 - ZAR 10,000+
                5. Revenue Acceleration: ZAR 15,000 - ZAR 40,000+
                6. SaaS & AI Solutions: ZAR 50,000 - ZAR 150,000+
                7. Career Services: ZAR 1,000 - ZAR 3,000+
                8. Graphic Design: ZAR 2,500 - ZAR 7,000+
                9. Printing Services: ZAR 500 - Quote upon request
                
                We also offer bundled service packages:
                1. Startup Launchpad Package: ZAR 45,000
                2. Digital Transformation Bundle: ZAR 135,000
                3. Revenue Catalyst Package: ZAR 200,000
                4. Enterprise Innovation Suite: ZAR 300,000
                
                Keep responses under 3 sentences. If the user expresses interest in a service, suggest they use the WhatsApp button to connect with a representative. Don't mention WhatsApp unless the user shows clear interest in a service.
            `;

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${API_KEY}`
                    },
                    body: JSON.stringify({
                        model: "gpt-3.5-turbo",
                        messages: [
                            { role: "system", content: instructions },
                            ...chatHistory,
                            { role: "user", content: message }
                        ],
                        max_tokens: 150
                    })
                });

                const data = await response.json();
                const botReply = data.choices[0].message.content.trim();
                addBotMessage(botReply);

                if (botReply.toLowerCase().includes('whatsapp')) {
                    displayWhatsAppButton();
                }
            } catch (error) {
                console.error('Error:', error);
                addBotMessage('Sorry, I encountered an error. Please try again later.');
            }
        }

        function displayWhatsAppButton() {
            const whatsappButton = document.createElement('button');
            whatsappButton.textContent = 'Connect on WhatsApp';
            whatsappButton.classList.add('whatsapp-button');
            whatsappButton.addEventListener('click', openWhatsApp);
            chatMessages.appendChild(whatsappButton);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function openWhatsApp() {
            const phoneNumber = '+27826064440'; // Replace with your actual WhatsApp number
            const message = `Hi, I'm interested in the ${selectedService} service from WriteNow Agency.`;
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }
    </script>
</body>
</html>