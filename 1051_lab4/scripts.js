fetchBakeryItems();


const addBakeryItemForm = document.getElementById('addBakeryItemForm');
addBakeryItemForm.addEventListener('submit', function (event) {
    event.preventDefault(); 
    const formData = new FormData(addBakeryItemForm);

    
    fetch('add_bakery_item.php', {
        method: 'POST',
        body: formData,
    })
        .then(response => response.text())
        .then(data => {
            alert(data); 

            if (data.includes('added successfully')) {
                fetchBakeryItems();
            }
        })
        .catch(error => console.error('Error:', error));
});


function fetchBakeryItems() {
    fetch('get_bakery_items.php')
        .then(response => response.json())
        .then(data => displayBakeryItemNames(data));
}

function displayBakeryItemNames(bakeryItems) {
    const bakeryItemListDiv = document.getElementById('bakeryItemList');
    bakeryItemListDiv.innerHTML = ''; 

    bakeryItems.forEach(item => {
        const itemDiv = document.createElement('div');
        itemDiv.textContent = item.name; 
        bakeryItemListDiv.appendChild(itemDiv);
    });
}
