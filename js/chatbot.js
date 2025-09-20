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

        // Add event listener for the call button
        document.getElementById('call-button').addEventListener('click', () => {
            window.location.href = 'tel:+27826064440'; // Replace with your actual phone number
        });
        
    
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
            chatMessages.scrollTop = chatMessages.scrollHeight; // Scrolls to the latest message
        }
    
        async function fetchOpenAIResponse(message) {
            const API_KEY = 'YOUR_OPENAI_API_KEY_HERE'; // Replace with your actual OpenAI API key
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
            chatMessages.scrollTop = chatMessages.scrollHeight; // Ensure new elements are visible
        }
    
        function openWhatsApp() {
            const phoneNumber = '+27826064440'; // Replace with your actual WhatsApp number
            const message = `Hi, I'm interested in the ${selectedService} service from WriteNow Agency.`;
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }