
let search = document.querySelector('.search-box');
let searchInput = document.querySelector('.search-box input');

document.querySelector('#search-icon').onclick = () => {
    search.classList.toggle('active');
    if (search.classList.contains('active')) {
        searchInput.focus();
    }
}

// Search Filtering Logic
searchInput.addEventListener('input', () => {
    const query = searchInput.value.toLowerCase();
    const boxes = document.querySelectorAll('.Menu-container .box');

    boxes.forEach(box => {
        const title = box.querySelector('h3').innerText.toLowerCase();
        if (title.includes(query)) {
            box.style.display = '';
        } else {
            box.style.display = 'none';
        }
    });
});

// Cart logic
let cart = JSON.parse(localStorage.getItem('cart')) || [];
updateCartCount();

// Fetch products from backend
document.addEventListener('DOMContentLoaded', () => {
    fetch('backend/get_products.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            return response.json();
        })
        .then(products => {
            const container = document.getElementById('menu-container');
            if (products.length === 0) {
                container.innerHTML = '<p style="text-align:center; width:100%;">No menu items found in database.</p>';
                return;
            }
            products.forEach(product => {
                const box = document.createElement('div');
                box.classList.add('box');
                box.innerHTML = `
                    <img src="${product.image_url}" alt="${product.name}">
                    <h3>${product.name}</h3>
                    <div class="content">
                        <span>Rs.${product.price}/=</span>
                        <button class="add-to-cart-btn" onclick="addToCart(event, ${product.id}, '${product.name}', ${product.price})">Add To Cart</button>
                    </div>
                `;
                container.appendChild(box);
            });
        })
        .catch(error => {
            console.error('Error fetching products:', error);
            const container = document.getElementById('menu-container');
            container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: red;"><h3>Error Loading Menu</h3><p>Could not connect to the backend.</p><p>Please ensure:</p><ul style="list-style: none;"><li>1. You are running this site via XAMPP (http://localhost/...)</li><li>2. You are NOT opening the file directly (file://...)</li><li>3. The database is created and running.</li></ul></div>';
        });
});

function addToCart(event, id, name, price) {
    event.preventDefault();

    // Check if user is logged in
    checkAuthStatus().then(authStatus => {
        if (!authStatus.logged_in) {
            alert('You must be logged in to add items to cart. Please log in or register.');
            window.location.href = 'login.html';
            return;
        }

        // Check if item already exists
        const existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({ id, name, price, quantity: 1 });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        showNotification(name + " added to cart!");
    });
}

function updateCartCount() {
    const countElement = document.getElementById('cart-count');
    if (countElement) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        countElement.innerText = totalItems;
    }
}

function showNotification(message) {
    let container = document.getElementById('notification-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'notification-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'notification-toast';
    toast.innerText = message;

    container.appendChild(toast);

    // Remove after 3 seconds
    setTimeout(() => {
        toast.style.animation = 'fadeOut 0.5s ease-out forwards';
        setTimeout(() => {
            toast.remove();
        }, 500);
    }, 3000);
}
