// Thumbnail image switcher
document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImage = document.getElementById('main-product-image');
    
    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            // Remove active class from all thumbnails
            thumbnails.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked thumbnail
            this.classList.add('active');
            
            // Change main image
            const newImageSrc = this.getAttribute('data-image');
            mainImage.src = newImageSrc;
        });
    });
    
    // Add to cart functionality
    const addToCartBtn = document.querySelector('.add-to-cart-btn');
    addToCartBtn.addEventListener('click', function() {
        alert('Produto adicionado ao carrinho!');
        // In a real implementation, you would add the product to the cart here
    });
    
    // Footer contact form functionality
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
});