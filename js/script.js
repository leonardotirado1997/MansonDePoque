function setupNewsletterButton() {
        subscribeBtn.addEventListener('click', function() {
            const emailInput = document.querySelector('.newsletter-email');
            const email = emailInput.value.trim();
           
            if (validateEmail(email)) {
                showMessage('Inscrição realizada com sucesso!', 'success');
                emailInput.value = '';
            } else {
                showMessage('Por favor, insira um e-mail válido.', 'error');
            }
        });
    }
   
    // Função para contato
     const sendContactBtn = document.querySelector('.send-contact');
    sendContactBtn.addEventListener('click', function() {
        const name = document.querySelector('.contact-name').value.trim();
        const email = document.querySelector('.contact-email').value.trim();
        const message = document.querySelector('.contact-message').value.trim();
        
        if (name && email && message) {
            if (validateEmail(email)) {
                showMessage('Mensagem enviada com sucesso! Entraremos em contato em breve.', 'success');
                
                // Clear fields
                document.querySelector('.contact-name').value = '';
                document.querySelector('.contact-email').value = '';
                document.querySelector('.contact-message').value = '';
            } else {
                showMessage('Por favor, insira um e-mail válido.', 'error');
            }
        } else {
            showMessage('Por favor, preencha todos os campos.', 'error');
        }
    });
    
    // Newsletter functionality
    const subscribeBtn = document.querySelector('.subscribe-btn');
    subscribeBtn.addEventListener('click', function() {
        showMessage('E-mail copiado para a área de transferência!', 'success');
    });
    
    // Email validation function
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Message display function
    function showMessage(message, type) {
        // Remove existing messages
        const existingMessages = document.querySelectorAll('.success-message');
        existingMessages.forEach(msg => msg.remove());
        
        // Create new message
        const messageDiv = document.createElement('div');
        messageDiv.className = `success-message ${type === 'error' ? 'alert alert-danger' : 'alert alert-success'}`;
        messageDiv.textContent = message;
        messageDiv.style.display = 'block';
        
        // Add to DOM
        document.body.appendChild(messageDiv);
        
        // Position the message
        messageDiv.style.position = 'fixed';
        messageDiv.style.top = '20px';
        messageDiv.style.right = '20px';
        messageDiv.style.zIndex = '1000';
        messageDiv.style.maxWidth = '300px';
        
    // Remove after 5 seconds
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}