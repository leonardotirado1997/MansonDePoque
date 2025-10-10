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
    function setupContactButton() {
        sendContactBtn.addEventListener('click', function() {
            const name = document.querySelector('.contact-name').value.trim();
            const email = document.querySelector('.contact-email').value.trim();
            const message = document.querySelector('.contact-message').value.trim();
           
            if (name && email && message) {
                if (validateEmail(email)) {
                    showMessage('Mensagem enviada com sucesso! Entraremos em contato em breve.', 'success');
                   
                    // Limpar campos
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
    }
   
    // Função para validar e-mail
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
   
    // Função para mostrar mensagens
    function showMessage(message, type) {
        // Remover mensagens anteriores
        const existingMessages = document.querySelectorAll('.success-message');
        existingMessages.forEach(msg => msg.remove());
       
        // Criar nova mensagem
        const messageDiv = document.createElement('div');
        messageDiv.className = `success-message ${type === 'error' ? 'alert alert-danger' : 'alert alert-success'}`;
        messageDiv.textContent = message;
        messageDiv.style.display = 'block';
       
        // Adicionar ao DOM
        document.body.appendChild(messageDiv);
       
        // Posicionar a mensagem
        messageDiv.style.position = 'fixed';
        messageDiv.style.top = '20px';
        messageDiv.style.right = '20px';
        messageDiv.style.zIndex = '1000';
        messageDiv.style.maxWidth = '300px';
       
        // Remover após 5 segundos
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }
   
    // Função para atualizar carrinho
    function setupUpdateCartButton() {
        updateCartBtn.addEventListener('click', function() {
            showMessage('Carrinho atualizado com sucesso!', 'success');
            updateCartTotal();
        });
    }
   
    // Inicializar todas as funcionalidades
    function init() {
        setupQuantityButtons();
        setupVoucherButton();
        setupCheckoutButton();
        setupNewsletterButton();
        setupContactButton();
        setupUpdateCartButton();
        updateCartTotal();
       
        console.log('Carrinho de Compras - Laura inicializado com sucesso!');
    }
   
    // Inicializar o script
    init();
 