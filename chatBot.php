<?php
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "p0z03xzh1l");
</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WriteNow Agency Chatbot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #357abd;
            --text-color: #333;
            --bg-color: #f9f9f9;
            --chat-user-bg: #e3f2fd;
            --chat-bot-bg: #f0f0f0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
        }

        #chatbot-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 380px;
            height: 550px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.15);
            display: none;
            flex-direction: column;
            overflow: hidden;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        #chatbot-header {
            background-color: var(--primary-color);
            color: #fff;
            padding: 15px 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        #chatbot-header img {
            width: 35px;
            height: 35px;
            margin-right: 12px;
            border-radius: 50%;
        }

        #close-chat {
            margin-left: auto;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        #close-chat:hover {
            transform: scale(1.1);
        }

        #chat-messages {
            flex-grow: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .user, .bot {
            margin: 8px 0;
            padding: 12px 16px;
            border-radius: 18px;
            max-width: 85%;
            word-wrap: break-word;
            line-height: 1.4;
            position: relative;
        }

        .user {
            background-color: var(--chat-user-bg);
            align-self: flex-end;
            margin-left: auto;
            border-bottom-right-radius: 5px;
        }

        .bot {
            background-color: var(--chat-bot-bg);
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }

        #service-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 10px;
            background-color: rgba(74, 144, 226, 0.1);
            border-top: 1px solid #e0e0e0;
        }

        #service-buttons button {
            background-color: #fff;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            border-radius: 20px;
            padding: 8px 15px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9em;
            font-weight: 500;
        }

        #service-buttons button:hover {
            background-color: var(--primary-color);
            color: #fff;
        }

        #user-input {
            display: flex;
            padding: 15px;
            background-color: #fff;
            border-top: 1px solid #e0e0e0;
        }

        #user-input input {
            flex-grow: 1;
            border: 1px solid #e0e0e0;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        #user-input input:focus {
            border-color: var(--primary-color);
        }

        #user-input button {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            margin-left: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #user-input button:hover {
            background-color: var(--secondary-color);
            transform: scale(1.05);
        }

        #chat-icon {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--primary-color);
            color: #fff;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            z-index: 999;
        }

        #chat-icon:hover {
            background-color: var(--secondary-color);
            transform: scale(1.1);
        }

        .whatsapp-button {
            background-color: #25D366;
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            margin: 15px auto;
            cursor: pointer;
            display: block;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 1em;
            box-shadow: 0 2px 10px rgba(37, 211, 102, 0.3);
        }

        .whatsapp-button:hover {
            background-color: #128C7E;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
        }

        /* Scrollbar Styling */
        #chat-messages::-webkit-scrollbar {
            width: 8px;
        }

        #chat-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        #chat-messages::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        #chat-messages::-webkit-scrollbar-thumb:hover {
            background: #757575;
        }

        @media (max-width: 480px) {
            #chatbot-container {
                width: 100%;
                height: 100%;
                bottom: 0;
                right: 0;
                border-radius: 0;
            }
            
            #chat-icon {
                width: 50px;
                height: 50px;
                bottom: 10px;
                right: 10px;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .user, .bot {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</head>
<body>
    <div id="chatbot-container">
        <div id="chatbot-header">
            <img src="https://via.placeholder.com/35" alt="WriteNow Logo">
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
                addBotMessage("Hello! I'm Linda, your virtual AI assistant for WriteNow Agency. How can I help you today? You can ask about our services or click one of the buttons below to learn more.");
                displayServiceButtons();
            }
        }
    
        function closeChatt() {
            chatbotContainer.style.display = 'none';
            chatIcon.style.display = 'flex';
        }
    
        function displayServiceButtons() {
            const services = [
               
                'Web Development',
                'Advanced Web SEO',
                'SaaS Solutions',
                'Artificial Intelligence Solutions',
                'Bundled Packages',
                'Custom Software Services'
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
            const API_KEY = 'YOUR_OPENAI_API_KEY_HERE'; // Replace with your actual OpenAI API key
            const API_URL = 'https://api.openai.com/v1/chat/completions';
    
            const instructions = `
                You are Linda, a virtual AI assistant for WriteNow Agency. Provide brief, engaging responses about our services:
                1. Web Development: ZAR 8,000 - ZAR 40,000+
                2. SaaS & AI Solutions: ZAR 30,000 - ZAR 150,000+
                3. Custom Software Development: ZAR 15,000 - ZAR 40,000+

                
                We also offer bundled service packages:
                1. 45% OFF: Web + AI Starter Bundle
                2. 40% OFF: SaaS Development Package
                3. 50% OFF: Enterprise AI Solutions

                
                Keep responses under 3 sentences. If the user expresses interest in a service, suggest they use the WhatsApp button to connect with a representative. Don't mention WhatsApp unless the user shows clear interest in a service. Please do not answer any other question which is not related to writenow agemncy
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